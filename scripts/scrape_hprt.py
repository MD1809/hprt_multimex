#!/usr/bin/env python3
"""
Scraper & Vietnamese Technical Normalizer for HPRT Vietnam (hprt.com.vn).
Extracts product catalog, images, specs, solutions, and Multimex references
from www.hprt.com, vn.hprt.com, and multimex.com.vn.
"""

import json
import os
import re
import time
import urllib.parse
import urllib.request
from concurrent.futures import ThreadPoolExecutor, as_completed
from pathlib import Path
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parent.parent
DATA_DIR = ROOT / "data"
IMG_DIR = DATA_DIR / "images"
PROD_IMG_DIR = IMG_DIR / "products"
SITE_IMG_DIR = IMG_DIR / "site"
SOL_IMG_DIR = IMG_DIR / "solutions"

for d in (DATA_DIR, PROD_IMG_DIR, SITE_IMG_DIR, SOL_IMG_DIR):
    d.mkdir(parents=True, exist_ok=True)

HEADERS = {
    "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 "
                  "(KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36"
}

# Category mapping (English HPRT -> Standardized Vietnamese)
CATEGORY_MAP = {
    "1029": {
        "slug": "may-in-hoa-don-pos",
        "hprt_slug": "POS-PRINTERS",
        "name_en": "POS Receipt Printers",
        "name_vn": "Máy in hóa đơn POS",
        "description_vn": "Dòng máy in hóa đơn nhiệt tốc độ cao 58mm/80mm cho quầy thu ngân, nhà hàng, siêu thị, chuỗi bán lẻ và bếp.",
        "order": 1,
    },
    "1030": {
        "slug": "may-in-ma-vach-tem-nhan",
        "hprt_slug": "Label-Printers",
        "name_en": "Barcode / Label Printers",
        "name_vn": "Máy in mã vạch & Tem nhãn",
        "description_vn": "Máy in tem nhãn mã vạch để bàn và công nghiệp hỗ trợ in nhiệt trực tiếp / truyền nhiệt gián tiếp, độ phân giải 203/300/600 dpi.",
        "order": 2,
    },
    "1031": {
        "slug": "may-in-di-dong",
        "hprt_slug": "Mobile-Printers",
        "name_en": "Mobile Printers",
        "name_vn": "Máy in di động",
        "description_vn": "Máy in hóa đơn và tem nhãn cầm tay nhỏ gọn kết nối Bluetooth/Wi-Fi, pin dung lượng cao cho giao nhận, kho bãi và bán hàng lưu động.",
        "order": 3,
    },
    "1036": {
        "slug": "may-quet-ma-vach",
        "hprt_slug": "Scanners",
        "name_en": "Barcode Scanners",
        "name_vn": "Máy quét mã vạch",
        "description_vn": "Máy quét mã vạch 1D/2D cầm tay, để bàn và không dây tốc độ cao cho bán lẻ, kho vận, y tế và dây chuyền sản xuất.",
        "order": 4,
    },
    "1043": {
        "slug": "thiet-bi-kiem-kho-pda",
        "hprt_slug": "PDA",
        "name_en": "PDA & RFID Terminals",
        "name_vn": "Thiết bị kiểm kho PDA & RFID",
        "description_vn": "Thiết bị kiểm kho di động Android tích hợp đầu đọc mã vạch 1D/2D và RFID UHF chuyên dụng cho quản lý kho thông minh.",
        "order": 5,
    },
    "1040": {
        "slug": "may-in-truyen-nhiet-tto",
        "hprt_slug": "TTO-Printers",
        "name_en": "Thermal Transfer Overprinters (TTO)",
        "name_vn": "Máy in truyền nhiệt TTO công nghiệp",
        "description_vn": "Giải pháp in date, mã QR, số lô trực tiếp trên bao bì mềm tốc độ cao cho dây chuyền thực phẩm, dược phẩm và đóng gói.",
        "order": 6,
    },
    "1041": {
        "slug": "may-in-det-ky-thuat-so",
        "hprt_slug": "Digital-Textile-Printers",
        "name_en": "Digital Textile Printers",
        "name_vn": "Máy in vải kỹ thuật số",
        "description_vn": "Hệ thống máy in phun kỹ thuật số công nghiệp DTF/DTG và in chuyển nhiệt khổ lớn cho ngành dệt may.",
        "order": 7,
    },
    "1042": {
        "slug": "may-in-3d-cong-nghiep",
        "hprt_slug": "3D-PRINTERS",
        "name_en": "Industrial / Commercial 3D Printers",
        "name_vn": "Máy in 3D công nghiệp",
        "description_vn": "Giải pháp in 3D kim loại (SLM) và nhựa công nghiệp (SLA/FDM) phục vụ tạo mẫu nhanh và sản xuất chính xác.",
        "order": 8,
    },
    "2112": {
        "slug": "can-dien-tu-thuong-mai",
        "hprt_slug": "Commercial-Scale",
        "name_en": "Commercial Scales & Packaging",
        "name_vn": "Cân điện tử & Đóng gói",
        "description_vn": "Cân in tem nhãn AI, cân tính tiền siêu thị và máy bọc màng thực phẩm cho chuỗi bán lẻ hiện đại.",
        "order": 9,
    },
    "1038": {
        "slug": "thiet-bi-in-tieu-dung",
        "hprt_slug": "Consumer-Electronics",
        "name_en": "Consumer & Portable Printers",
        "name_vn": "Máy in ảnh & Thiết bị cá nhân",
        "description_vn": "Máy in ảnh mini, máy in tài liệu A4 di động, máy in nhãn bỏ túi và máy in đơn hàng thương mại điện tử.",
        "order": 10,
    },
}

# Technical spec dictionary (English -> accurate natural Vietnamese)
SPEC_GROUP_VN = {
    "model": "Phiên bản / Model",
    "print": "Thông số in ấn",
    "print specifications": "Thông số in ấn",
    "printing": "Thông số in ấn",
    "paper": "Thông số giấy / Vật liệu in",
    "paper specifications": "Thông số giấy / Vật liệu in",
    "media": "Thông số giấy / Tem nhãn",
    "media specifications": "Thông số giấy / Tem nhãn",
    "ribbon": "Thông số mực in (Ribbon)",
    "ribbon specifications": "Thông số mực in (Ribbon)",
    "characters": "Bộ ký tự & Phông chữ",
    "character": "Bộ ký tự & Phông chữ",
    "fonts": "Phông chữ & Ký tự",
    "barcodes": "Mã vạch hỗ trợ",
    "barcode": "Mã vạch hỗ trợ",
    "sensors": "Cảm biến",
    "sensor": "Cảm biến",
    "communication interface": "Cổng kết nối & Giao tiếp",
    "interface": "Cổng kết nối & Giao tiếp",
    "interfaces": "Cổng kết nối & Giao tiếp",
    "connectivity": "Kết nối",
    "alarm": "Cảnh báo & Âm thanh",
    "cutter": "Dao cắt tự động",
    "memory": "Bộ nhớ",
    "electrical": "Thông số nguồn điện",
    "electrical specifications": "Thông số nguồn điện",
    "power": "Nguồn điện",
    "reliability": "Độ bền & Tuổi thọ",
    "environmental": "Môi trường hoạt động",
    "environmental requirements": "Môi trường hoạt động",
    "environment": "Môi trường hoạt động",
    "led indicator": "Đèn báo trạng thái LED",
    "indicator": "Đèn báo trạng thái",
    "physical": "Thông số vật lý",
    "physical characteristics": "Thông số vật lý",
    "dimension": "Kích thước & Trọng lượng",
    "dimensions": "Kích thước & Trọng lượng",
    "software": "Phần mềm & Trình điều khiển",
    "driver": "Trình điều khiển & SDK",
    "accessories": "Phụ kiện & Tùy chọn",
    "options": "Tùy chọn mở rộng",
    "scanning": "Thông số quét mã vạch",
    "scan performance": "Hiệu năng quét",
    "performance": "Hiệu năng hệ thống",
    "battery": "Pin & Nguồn",
    "wireless": "Kết nối không dây",
    "system": "Hệ thống & Vi xử lý",
    "general": "Thông số chung",
}

SPEC_KEY_VN = {
    "model": "Model",
    "print method": "Công nghệ in",
    "printing method": "Công nghệ in",
    "resolution": "Độ phân giải",
    "print speed": "Tốc độ in",
    "printing speed": "Tốc độ in",
    "max. print speed": "Tốc độ in tối đa",
    "print width": "Khổ in tối đa",
    "max. print width": "Khổ in tối đa",
    "print length": "Chiều dài in tối đa",
    "max. print length": "Chiều dài in tối đa",
    "page mode": "Chế độ trang (Page Mode)",
    "commands": "Ngôn ngữ lệnh",
    "command": "Ngôn ngữ lệnh",
    "emulation": "Ngôn ngữ giả lập",
    "paper feeding direction": "Hướng nạp giấy",
    "type": "Loại",
    "paper type": "Loại giấy",
    "media type": "Loại vật liệu in",
    "width": "Khổ giấy / Chiều rộng",
    "paper width": "Khổ giấy",
    "media width": "Khổ tem nhãn",
    "thickness": "Độ dày giấy",
    "paper thickness": "Độ dày giấy",
    "media thickness": "Độ dày vật liệu",
    "max. outer diameter of paper roll": "Đường kính cuộn giấy tối đa",
    "paper roll diameter": "Đường kính cuộn giấy",
    "paper core": "Đường kính lõi giấy",
    "length": "Chiều dài",
    "characters": "Bộ ký tự",
    "character set": "Bộ ký tự",
    "1d": "Mã vạch 1D",
    "2d": "Mã vạch 2D",
    "standard": "Tiêu chuẩn",
    "optional": "Tùy chọn",
    "sensors": "Cảm biến",
    "interface": "Cổng giao tiếp",
    "interfaces": "Cổng giao tiếp",
    "cutter": "Dao cắt",
    "cutter life": "Tuổi thọ dao cắt",
    "cutting method": "Kiểu cắt",
    "cutter jam solution": "Chống kẹt dao cắt",
    "ram": "Bộ nhớ RAM",
    "flash": "Bộ nhớ Flash",
    "memory": "Bộ nhớ",
    "input": "Nguồn vào",
    "output": "Nguồn ra",
    "power supply": "Nguồn cấp",
    "battery": "Dung lượng pin",
    "tph life": "Tuổi thọ đầu in (TPH)",
    "print head life": "Tuổi thọ đầu in (TPH)",
    "drop test": "Chống rơi vỡ",
    "ip rating": "Chuẩn kháng bụi/nước",
    "operating": "Môi trường vận hành",
    "operation": "Môi trường vận hành",
    "storage": "Môi trường bảo quản",
    "power": "Đèn nguồn",
    "feed": "Đèn nạp giấy",
    "error": "Đèn báo lỗi",
    "dimensions (l × w × h)": "Kích thước (D × R × C)",
    "dimensions (l x w x h)": "Kích thước (D × R × C)",
    "dimensions": "Kích thước",
    "dimension": "Kích thước",
    "weight": "Trọng lượng",
    "driver": "Trình điều khiển (Driver)",
    "drivers": "Trình điều khiển (Driver)",
    "utility": "Tiện ích cấu hình (Utility)",
    "sdk": "Bộ phát triển (SDK)",
    "os": "Hệ điều hành hỗ trợ",
    "cpu": "Vi xử lý (CPU)",
    "display": "Màn hình",
    "camera": "Camera",
    "scan angle": "Góc quét",
    "light source": "Nguồn sáng",
    "image sensor": "Cảm biến ảnh",
    "depth of field": "Độ sâu trường quét",
    "bluetooth": "Bluetooth",
    "wi-fi": "Wi-Fi",
    "wifi": "Wi-Fi",
    "color": "Màu sắc",
    "warranty": "Bảo hành",
}

PHRASE_REPLACEMENTS = [
    ("Direct Thermal", "In nhiệt trực tiếp"),
    ("Thermal Transfer", "Truyền nhiệt gián tiếp (Ribbon)"),
    ("Direct thermal", "In nhiệt trực tiếp"),
    ("Thermal receipt paper", "Giấy in hóa đơn nhiệt"),
    ("Thermal label", "Tem nhãn nhiệt"),
    ("Support", "Hỗ trợ"),
    ("Upward", "Nạp giấy phía trên"),
    ("Front", "Nạp giấy phía trước"),
    ("Partial cut", "Cắt một phần (Partial cut)"),
    ("Full cut", "Cắt đứt hoàn toàn (Full cut)"),
    ("Partial/Full cut", "Cắt một phần / Cắt đứt"),
    ("Cash drawer", "Cổng két thu ngân (RJ11)"),
    ("cash drawer", "cổng két thu ngân"),
    ("Paper end", "Hết giấy"),
    ("Cover open", "Mở nắp"),
    ("Black mark sensor", "Cảm biến điểm đen (Black Mark)"),
    ("Gap sensor", "Cảm biến khe hở (Gap)"),
    ("Internal buzzer", "Còi báo tích hợp"),
    ("Non-condensing", "không ngưng tụ"),
    ("non-condensing", "không ngưng tụ"),
    ("Thermal Receipt Printer", "Máy in hóa đơn nhiệt"),
    ("Thermal POS Receipt Printer", "Máy in hóa đơn POS nhiệt"),
    ("Thermal POS Bill Printer", "Máy in hóa đơn POS nhiệt"),
    ("Thermal Kitchen Receipt Printer", "Máy in hóa đơn nhà bếp"),
    ("Thermal Kitchen Printer", "Máy in hóa đơn nhà bếp nhiệt"),
    ("Thermal POS Printer", "Máy in hóa đơn POS nhiệt"),
    ("Thermal Ticket Printer", "Máy in vé / hóa đơn nhiệt"),
    ("Tablet POS Station Printer", "Máy in POS tích hợp giá đỡ máy tính bảng"),
    ("Receipt Printer", "Máy in hóa đơn"),
    ("Barcode Label Printer", "Máy in tem nhãn mã vạch"),
    ("Industrial Barcode Printer", "Máy in mã vạch công nghiệp"),
    ("Desktop Label Printer", "Máy in tem nhãn để bàn"),
    ("Thermal Label Printer", "Máy in tem nhãn nhiệt"),
    ("Shipping Label Printer", "Máy in đơn hàng / tem vận chuyển"),
    ("Inkless Sticker Printer", "Máy in tem dán không dùng mực"),
    ("Mobile Receipt Printer", "Máy in hóa đơn di động"),
    ("Mobile Label Printer", "Máy in tem nhãn di động"),
    ("Mobile Printer", "Máy in di động"),
    ("Handheld Barcode Scanner", "Máy quét mã vạch cầm tay"),
    ("Wireless Barcode Scanner", "Máy quét mã vạch không dây"),
    ("Desktop Barcode Scanner", "Máy quét mã vạch để bàn"),
    ("Barcode Scanner", "Máy quét mã vạch"),
    ("Portable A4 Printer", "Máy in A4 di động"),
    ("Portable Document Printer", "Máy in tài liệu di động"),
    ("Dye-Sublimation Portable", "Máy in ảnh di động in nhiệt thăng hoa"),
    ("Photo Printer", "Máy in ảnh"),
    ("Instant Camera", "Máy ảnh chụp lấy liền"),
    ("Commercial Scale", "Cân điện tử thương mại"),
    ("POS Printer", "Máy in POS"),
    ("Label Printer", "Máy in tem nhãn"),
    ("3-inch", "80mm (3-inch)"),
    ("3-Inch", "80mm (3-inch)"),
    ("2-inch", "58mm (2-inch)"),
    ("2-Inch", "58mm (2-inch)"),
    ("4-inch", "110mm (4-inch)"),
    ("4-Inch", "110mm (4-inch)"),
    ("Max.", "Tối đa"),
    ("Up to", "Lên đến"),
    ("Optional", "Tùy chọn"),
    ("Standard", "Tiêu chuẩn"),
]

WORD_REPLACEMENTS = [
    (r"\bDefaulted\b", "Tích hợp sẵn"),
    (r"\bDefault\b", "Mặc định"),
    (r"\bSupport\b", "Hỗ trợ"),
]


def translate_spec_group(text: str) -> str:
    k = text.strip().lower()
    if k in SPEC_GROUP_VN:
        return SPEC_GROUP_VN[k]
    for en, vn in SPEC_GROUP_VN.items():
        if en in k:
            return vn
    return text.strip()


def translate_spec_key(text: str) -> str:
    k = re.sub(r"\s+", " ", text.strip().lower())
    if k in SPEC_KEY_VN:
        return SPEC_KEY_VN[k]
    for en, vn in SPEC_KEY_VN.items():
        if k == en or k.startswith(en + " "):
            return vn
    return text.strip()


def translate_phrase(text: str) -> str:
    out = re.sub(r"\s+", " ", text).strip()
    for en, vn in PHRASE_REPLACEMENTS:
        out = out.replace(en, vn)
    for pat, vn in WORD_REPLACEMENTS:
        out = re.sub(pat, vn, out)
    return out


def fetch(url: str, binary: bool = False, retries: int = 2):
    for attempt in range(retries + 1):
        try:
            req = urllib.request.Request(url, headers=HEADERS)
            with urllib.request.urlopen(req, timeout=25) as r:
                raw = r.read()
                return raw if binary else raw.decode("utf-8", "ignore")
        except Exception as e:
            if attempt == retries:
                raise e
            time.sleep(0.6)


def post_json(url: str):
    req = urllib.request.Request(url, data=b"", headers=HEADERS)
    with urllib.request.urlopen(req, timeout=25) as r:
        return json.loads(r.read().decode("utf-8"))


def download_image(url: str, dest_dir: Path, filename_hint: str = "") -> str:
    if not url:
        return ""
    if url.startswith("/"):
        url = "https://www.hprt.com" + url
    elif not url.startswith("http"):
        return ""
    parsed = urllib.parse.urlparse(url)
    ext = Path(parsed.path).suffix.lower()
    if ext not in (".jpg", ".jpeg", ".png", ".webp", ".gif", ".svg"):
        ext = ".jpg"
    clean_hint = re.sub(r"[^a-zA-Z0-9_-]", "-", filename_hint).strip("-").lower()
    orig_stem = re.sub(r"[^a-zA-Z0-9_-]", "-", Path(parsed.path).stem).strip("-").lower()[:40]
    fname = f"{clean_hint}-{orig_stem}{ext}" if clean_hint else f"{orig_stem}{ext}"
    if not fname or fname.startswith("."):
        fname = f"img-{abs(hash(url))}{ext}"
    dest = dest_dir / fname
    if dest.exists() and dest.stat().st_size > 500:
        return str(dest.relative_to(ROOT)).replace("\\", "/")
    try:
        # Encode spaces / non-ascii in URL path safely
        safe_path = urllib.parse.quote(urllib.parse.unquote(parsed.path), safe="/%")
        safe_url = urllib.parse.urlunparse(parsed._replace(path=safe_path))
        data = fetch(safe_url, binary=True)
        if len(data) > 200:
            dest.write_bytes(data)
            return str(dest.relative_to(ROOT)).replace("\\", "/")
    except Exception:
        pass
    return ""


def parse_spec_table(table) -> list:
    """Parse HTML spec table with rowspan/colspan into grouped Vietnamese & English specs."""
    groups = []
    current_group = "Thông số chung"
    current_group_en = "General"
    group_rows_left = 0
    key_rows_left = 0
    last_key_en = ""

    for tr in table.select("tr"):
        cells = tr.find_all(["th", "td"])
        if not cells:
            continue
        vals = [re.sub(r"\s+", " ", c.get_text(" ", strip=True)) for c in cells]
        rowspans = [int(c.get("rowspan") or 1) for c in cells]
        colspans = [int(c.get("colspan") or 1) for c in cells]

        idx = 0
        if group_rows_left <= 0:
            if len(vals) >= 3 or (len(vals) == 2 and colspans[0] == 1 and rowspans[0] > 1):
                current_group_en = vals[0] or "General"
                current_group = translate_spec_group(current_group_en)
                group_rows_left = rowspans[0]
                idx = 1
            elif len(vals) == 2 and colspans[0] == 2:
                # Group-less full width key + val
                key_en = vals[0]
                val_en = vals[1]
                groups.append({
                    "group_en": current_group_en,
                    "group_vn": current_group,
                    "key_en": key_en,
                    "key_vn": translate_spec_key(key_en),
                    "value_en": val_en,
                    "value_vn": translate_phrase(val_en),
                })
                continue

        if group_rows_left > 0:
            group_rows_left -= 1

        rem = vals[idx:]
        rem_rs = rowspans[idx:]
        if key_rows_left > 0:
            key_rows_left -= 1
            key_en = last_key_en
            val_en = " ".join(rem).strip()
        elif len(rem) >= 2:
            key_en = rem[0] or last_key_en
            if rem_rs[0] > 1:
                key_rows_left = rem_rs[0] - 1
                last_key_en = key_en
            val_en = " | ".join([v for v in rem[1:] if v])
        elif len(rem) == 1:
            key_en = last_key_en or "Thông số"
            val_en = rem[0]
        else:
            continue

        if not val_en or (not key_en and not val_en):
            continue
        if key_en.lower() == "model" and not val_en:
            continue

        groups.append({
            "group_en": current_group_en,
            "group_vn": current_group,
            "key_en": key_en,
            "key_vn": translate_spec_key(key_en),
            "value_en": val_en,
            "value_vn": translate_phrase(val_en),
        })

    # Group into structured list
    grouped = []
    seen_g = {}
    for item in groups:
        gname = item["group_vn"]
        if gname not in seen_g:
            seen_g[gname] = {"group": gname, "items": []}
            grouped.append(seen_g[gname])
        seen_g[gname]["items"].append({
            "label": item["key_vn"],
            "value": item["value_vn"],
            "label_en": item["key_en"],
            "value_en": item["value_en"],
        })
    return grouped


def scrape_product_detail(item: dict) -> dict:
    slug = item["slug"]
    url_en = f"https://www.hprt.com/Product/{slug}.html"
    try:
        html = fetch(url_en)
    except Exception as e:
        return {"error": str(e), **item}

    soup = BeautifulSoup(html, "html.parser")
    h1 = soup.select_one(".intro h1") or soup.select_one("h1")
    title_en = re.sub(r"\s+", " ", h1.get_text(" ", strip=True)) if h1 else item["model_code"]
    code_el = soup.select_one(".uc-productDetail-1-filter .code")
    model_code = re.sub(r"\s+", " ", code_el.get_text(" ", strip=True)) if code_el else item["model_code"]
    if not model_code:
        model_code = item["model_code"]

    # Highlights (merge wrapped continuation lines cleanly)
    highlights_en = []
    con_el = soup.select_one(".intro .con")
    if con_el:
        for p in con_el.find_all(["p", "li"]):
            raw_txt = re.sub(r"\s+", " ", p.get_text(" ", strip=True)).strip()
            if not raw_txt:
                continue
            starts_bullet = raw_txt[0] in ("•", "·", "-", "*") or p.name == "li"
            clean_txt = raw_txt.lstrip("•·-* ").strip()
            if not clean_txt:
                continue
            if starts_bullet or not highlights_en:
                highlights_en.append(clean_txt)
            else:
                highlights_en[-1] = highlights_en[-1] + " " + clean_txt
    highlights_en = [h for h in highlights_en if len(h) > 4]
    highlights_vn = [translate_phrase(h) for h in highlights_en[:8]]

    # Gallery images (deduplicated)
    gallery_urls = []
    seen_urls = set()
    for img in soup.select(".uc-productDetail-1 .swiper-slide img"):
        src = img.get("src") or img.get("data-src") or ""
        if src and src not in seen_urls:
            seen_urls.add(src)
            gallery_urls.append(src)
    if not gallery_urls and item.get("thumb_url"):
        gallery_urls.append(item["thumb_url"])

    # Download up to 4 gallery images locally
    prod_dir = PROD_IMG_DIR / re.sub(r"[^a-zA-Z0-9_-]", "-", slug).lower()
    prod_dir.mkdir(parents=True, exist_ok=True)
    local_gallery = []
    for idx, g_url in enumerate(gallery_urls[:4]):
        rel = download_image(g_url, prod_dir, f"{idx+1}")
        if rel:
            local_gallery.append(rel)
    if not local_gallery and item.get("thumb_url"):
        rel = download_image(item["thumb_url"], prod_dir, "thumb")
        if rel:
            local_gallery.append(rel)

    # Overview text & images
    overview_imgs = []
    for img in soup.select(".uc-productDetail-2 img"):
        src = img.get("src") or img.get("data-src") or ""
        if src:
            if src.startswith("/"):
                src = "https://www.hprt.com" + src
            overview_imgs.append(src)

    # Specs table
    specs_grouped = []
    tbl = soup.select_one(".uc-productDetail-3 table")
    if tbl:
        specs_grouped = parse_spec_table(tbl)

    # Downloads
    downloads = []
    for a in soup.select(".uc-productDetail-4 a.link"):
        href = a.get("href", "")
        label = re.sub(r"\s+", " ", a.get_text(" ", strip=True))
        if href and label:
            downloads.append({"type": label, "url": href})

    title_vn_base = translate_phrase(title_en)
    if model_code and model_code.lower() not in title_vn_base.lower():
        full_title_vn = f"{model_code} – {title_vn_base}"
    else:
        full_title_vn = title_vn_base

    return {
        "slug": slug,
        "wp_slug": re.sub(r"[^a-zA-Z0-9-]+", "-", slug).strip("-").lower(),
        "model_code": model_code,
        "title_en": title_en,
        "title_vn": full_title_vn,
        "short_tagline_vn": title_vn_base,
        "category_slug": item["category_slug"],
        "category_name_vn": item["category_name_vn"],
        "badge": item.get("badge", ""),
        "highlights_en": highlights_en,
        "highlights_vn": highlights_vn,
        "gallery_local": local_gallery,
        "gallery_remote": gallery_urls[:6],
        "overview_images_remote": overview_imgs[:10],
        "specs": specs_grouped,
        "downloads": downloads,
        "source_url_en": url_en,
        "source_url_vn": f"https://vn.hprt.com/Product/{slug}.html",
    }


def scrape_solutions() -> list:
    print("Fetching Solutions...")
    data = post_json("https://www.hprt.com/solutions_list").get("data", [])
    sol_vn_map = {
        "Catering-Industry": ("Giải pháp Nhà hàng, F&B & Chuỗi Đồ uống", "Tối ưu quy trình in hóa đơn order bếp, tem dán ly trà sữa, hóa đơn thanh toán nhanh chóng, chống nước dầu mỡ."),
        "Retail-Industry": ("Giải pháp Bán lẻ & Siêu thị", "Máy in hóa đơn POS tốc độ cao, cân in tem AI và máy quét mã vạch 2D giúp tăng tốc thanh toán và quản lý tồn kho."),
        "Logistics-Industry": ("Giải pháp Kho vận, Chuyển phát & E-Commerce", "In đơn vận chuyển tốc độ cao, máy in tem nhãn công nghiệp và PDA kiểm kho chuẩn xác cho chuỗi cung ứng."),
        "Healthcare-Industry": ("Giải pháp Y tế, Bệnh viện & Dược phẩm", "In vòng đeo tay bệnh nhân, tem nhãn ống nghiệm, đơn thuốc và mã vạch dược phẩm độ phân giải cao."),
        "Manufacturing-Industry": ("Giải pháp Sản xuất & Đóng gói Công nghiệp", "Máy in truyền nhiệt TTO, máy in mã vạch công nghiệp bền bỉ hoạt động liên tục 24/7 trên dây chuyền."),
    }
    solutions = []
    for s in data:
        page_url = s.get("page_url", "")
        title_en = s.get("title", "")
        title_vn, summary_vn = sol_vn_map.get(page_url, (translate_phrase(title_en), ""))
        solutions.append({
            "slug": re.sub(r"[^a-zA-Z0-9-]+", "-", page_url).strip("-").lower(),
            "page_url": page_url,
            "title_en": title_en,
            "title_vn": title_vn,
            "summary_vn": summary_vn,
            "source_url": f"https://www.hprt.com/Solutions/{page_url}.html",
        })
    return solutions


def scrape_site_assets():
    print("Downloading core HPRT & Multimex site assets...")
    assets = {
        "hprt_logo": "https://www.hprt.com/themes/simpleboot3/public/assets/newhprt/images/logo.png",
        "pillar_consumer": "https://www.hprt.com/themes/test/Consumer-Electronics.png",
        "pillar_commercial": "https://www.hprt.com/themes/test/Intelligent-Commercial.png",
        "pillar_industrial": "https://www.hprt.com/themes/test/Hanin-Industrial.png",
        "why_1": "https://www.hprt.com/themes/simpleboot3/public/assets/hprt/images/img74-2-1.jpg",
        "why_2": "https://www.hprt.com/themes/simpleboot3/public/assets/hprt/images/img74-2-2.jpg",
        "why_3": "https://www.hprt.com/themes/simpleboot3/public/assets/hprt/images/img74-2-3.jpg",
        "why_4": "https://www.hprt.com/themes/simpleboot3/public/assets/hprt/images/img74-2-4.jpg",
    }
    saved = {}
    for key, url in assets.items():
        saved[key] = download_image(url, SITE_IMG_DIR, key)

    # Also grab Multimex logo & TP80NC-H reference
    mx_data = {"logo_local": "", "products": []}
    try:
        mx_html = fetch("https://multimex.com.vn/")
        mxs = BeautifulSoup(mx_html, "html.parser")
        for img in mxs.select("img"):
            src = img.get("src") or img.get("data-src") or ""
            if "logo" in src.lower():
                if src.startswith("/"):
                    src = "https://multimex.com.vn" + src
                rel = download_image(src, SITE_IMG_DIR, "multimex-logo")
                if rel:
                    mx_data["logo_local"] = rel
                    break
        # Search HPRT on Multimex
        mx_search = fetch("https://multimex.com.vn/search?q=hprt")
        mss = BeautifulSoup(mx_search, "html.parser")
        seen_mx = set()
        for a in mss.select("a[href]"):
            href = a.get("href", "")
            txt = re.sub(r"\s+", " ", a.get_text(" ", strip=True))
            if "hprt" in href.lower() or "hprt" in txt.lower():
                full_url = urllib.parse.urljoin("https://multimex.com.vn/", href)
                if full_url not in seen_mx and "search?" not in full_url:
                    seen_mx.add(full_url)
                    mx_data["products"].append({"title": txt, "url": full_url})
    except Exception as e:
        mx_data["error"] = str(e)

    (DATA_DIR / "site_assets.json").write_text(json.dumps(saved, indent=2, ensure_ascii=False), encoding="utf-8")
    (DATA_DIR / "multimex_hprt.json").write_text(json.dumps(mx_data, indent=2, ensure_ascii=False), encoding="utf-8")
    return saved, mx_data


def main():
    print("=== HPRT VIETNAM SCRAPER STARTING ===")
    headers_data = post_json("https://www.hprt.com/product_list_headers").get("data", [])

    categories_out = []
    products_queue = {}

    for cat in headers_data:
        cid = str(cat.get("id", ""))
        if cid not in CATEGORY_MAP:
            continue
        meta = CATEGORY_MAP[cid]
        categories_out.append(meta)
        for p in cat.get("child_arr", []):
            slug = (p.get("url") or "").strip().strip("/")
            if not slug:
                continue
            badge_raw = (p.get("product_lab") or "").strip().lower()
            badge = "Nổi bật" if "hot" in badge_raw else ("Mới" if "new" in badge_raw else "")
            if slug not in products_queue:
                products_queue[slug] = {
                    "slug": slug,
                    "model_code": (p.get("p_model") or slug).strip(),
                    "badge": badge,
                    "thumb_url": p.get("img_url") or "",
                    "category_slug": meta["slug"],
                    "category_name_vn": meta["name_vn"],
                }

    # Also crawl category listing pages to catch any products omitted from top header
    for cid, meta in CATEGORY_MAP.items():
        cat_url = f"https://www.hprt.com/Product/{meta['hprt_slug']}/"
        try:
            html = fetch(cat_url)
            soup = BeautifulSoup(html, "html.parser")
            for tag in soup.select("header, footer, .hprt-nav-desktop, .hprt-nav-mobile"):
                tag.decompose()
            for a in soup.select("a[href*='/Product/']"):
                href = urllib.parse.urljoin(cat_url, a.get("href", ""))
                if href.endswith(".html") and "/Product/" in href:
                    rel = href.split("/Product/", 1)[1]
                    if "/" not in rel:
                        slug = rel[:-5]
                        if slug not in products_queue:
                            txt = re.sub(r"\s+", " ", a.get_text(" ", strip=True))
                            model_guess = txt.split(" ")[0] if txt else slug
                            img = a.select_one("img")
                            thumb = img.get("src") or img.get("data-src") or "" if img else ""
                            products_queue[slug] = {
                                "slug": slug,
                                "model_code": model_guess,
                                "badge": "",
                                "thumb_url": thumb,
                                "category_slug": meta["slug"],
                                "category_name_vn": meta["name_vn"],
                            }
        except Exception as e:
            print(f"Warn category {cat_url}: {e}")

    categories_out.sort(key=lambda x: x["order"])
    (DATA_DIR / "categories.json").write_text(json.dumps(categories_out, indent=2, ensure_ascii=False), encoding="utf-8")

    print(f"Queued {len(products_queue)} unique products across {len(categories_out)} categories.")
    products_out = []
    errors = []

    with ThreadPoolExecutor(max_workers=8) as ex:
        futures = {ex.submit(scrape_product_detail, item): slug for slug, item in products_queue.items()}
        for i, fut in enumerate(as_completed(futures), 1):
            res = fut.result()
            if "error" in res:
                errors.append(res)
            else:
                products_out.append(res)
            if i % 20 == 0 or i == len(futures):
                print(f"  Processed {i}/{len(futures)} products (ok={len(products_out)}, err={len(errors)})")

    products_out.sort(key=lambda x: (CATEGORY_MAP.get(next((k for k, v in CATEGORY_MAP.items() if v["slug"] == x["category_slug"]), "1029"), {}).get("order", 99), x["model_code"]))
    (DATA_DIR / "products.json").write_text(json.dumps(products_out, indent=2, ensure_ascii=False), encoding="utf-8")

    solutions = scrape_solutions()
    (DATA_DIR / "solutions.json").write_text(json.dumps(solutions, indent=2, ensure_ascii=False), encoding="utf-8")

    saved_assets, mx_data = scrape_site_assets()
    print(f"Done! Products={len(products_out)}, Errors={len(errors)}, Solutions={len(solutions)}, MultimexRefs={len(mx_data.get('products', []))}")
    if errors:
        (DATA_DIR / "scrape_errors.json").write_text(json.dumps(errors, indent=2, ensure_ascii=False), encoding="utf-8")


if __name__ == "__main__":
    main()
