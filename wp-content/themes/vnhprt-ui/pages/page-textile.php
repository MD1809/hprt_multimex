<?php
/**
 * Template Name: Digital Textile Printers (Máy in dệt kỹ thuật số)
 * Description: Bilingual (VI + EN) Digital Textile Printers landing page matching HPRT layout & sample data, with dynamic header/footer, Polylang language switch, and dynamic inquiry form.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_en = function_exists('hprt_lang') && hprt_lang() === 'en';
$img_base = get_template_directory_uri() . '/assets/images/textile/';

$lbl_learn_more = $is_en ? 'Learn More' : 'Tìm hiểu thêm';
$lbl_substrates = $is_en ? 'Substrates applicable:' : 'Chất liệu vải áp dụng:';
$lbl_printhead_qr = $is_en ? 'Printhead | Qty | Rows' : 'Đầu in | Số lượng | Hàng';
$lbl_speed = $is_en ? 'Printing speed (sqm/hr @1.6m)' : 'Tốc độ in (m²/giờ @1.6m)';
$lbl_width = $is_en ? 'Maximum printing width' : 'Khổ in tối đa';
$lbl_tailor = $is_en ? '(Tailor-made model could be 700*1000)' : '(Phiên bản tùy chỉnh có thể đạt 700*1000)';
$lbl_woven = $is_en
    ? 'Woven and knitted fabrics of cotton, linen, silk, nylon, polyester, blended, eslatic fabric and new developed fiber'
    : 'Vải dệt thoi và dệt kim từ cotton, lanh, lụa, nylon, polyester, vải pha, vải co giãn và sợi tổng hợp thế hệ mới';
$lbl_cut_piece = $is_en
    ? 'Cut-piece printing: cotton, linen, silk, nylon, polyester, blended, eslatic fabric and new developed fiber'
    : 'In bán thành phẩm (cắt mảnh): cotton, lanh, lụa, nylon, polyester, vải pha, vải co giãn và sợi thế hệ mới';
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/textile.css?v=1'); ?>">

<main class="hprt-textile-page">

    <section id="product-module" class="py-16 bg-gray-50">
        <div class="max-w-[1560px] mx-auto px-4">
            <!-- Module Title -->
            <div class="text-center my-10">
                <h1 class="text-3xl font-extrabold"><?php echo $is_en ? 'Digital Textile Printers' : 'Máy in dệt kỹ thuật số'; ?></h1>
                <div class="mt-4 w-24 h-1 bg-orange-500 mx-auto rounded-full"></div>
                <p class="mt-2 text-base lg:text-xl"><?php echo $is_en
                    ? 'Explore our industry-leading digital fabric printing solutions'
                    : 'Khám phá các giải pháp in vải kỹ thuật số hàng đầu trong ngành'; ?></p>
            </div>

            <!-- Sticky Category Navigation with 3-Level Dropdowns -->
            <div class="sticky top-16 z-40 bg-gray-50/90 backdrop-blur-lg rounded-xl shadow-lg py-3 px-4 mb-16 transition-all duration-300">

                <div class="grid grid-cols-2 gap-4 lg:hidden block text-left max-w-2xl mx-auto">
                    <h2>
                        <button id="btn-Single-Pass" class="menu-button flex items-center gap-2 px-5 py-2.5 text-sm text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                            Single Pass
                        </button>
                    </h2>
                    <h2>
                        <button id="btn-Direct-to-Fabric" class="menu-button flex items-center gap-2 px-5 py-2.5 text-sm text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                            <?php echo $is_en ? 'Direct to Fabric Printer' : 'Máy in trực tiếp lên vải'; ?>
                        </button>
                    </h2>
                    <h2>
                        <button id="btn-Dye-Sublimation" class="menu-button flex items-center gap-2 px-5 py-2.5 text-sm text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                            <?php echo $is_en ? 'Dye Sublimation Printer' : 'Máy in chuyển nhiệt thăng hoa'; ?>
                        </button>
                    </h2>
                    <h2>
                        <button id="btn-hybrid-printer" class="menu-button flex items-center gap-2 px-5 py-2.5 text-sm text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                            <?php echo $is_en ? 'Hybrid Printer' : 'Máy in lai (Hybrid)'; ?>
                        </button>
                    </h2>
                    <h2 class="col-span-2">
                        <button id="btn-Online-Sizing-Flatbed-Screen" class="menu-button flex items-center gap-2 px-5 py-2.5 text-sm text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="true">
                            <?php echo $is_en ? 'Online Sizing Flatbed Screen + Digital Printer Series' : 'Dòng máy in lụa phẳng kết hợp kỹ thuật số (Online Sizing)'; ?>
                        </button>
                    </h2>
                </div>

                <ul class="flex flex-wrap items-center justify-center gap-x-2 gap-y-2">
                    <li class="lg:block hidden">
                        <div class="relative group">
                            <h2>
                                <button id="btn-Single-Pass" class="menu-button flex items-center gap-2 px-5 py-2.5 text-base font-bold text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                                    <span>Single Pass</span>
                                    <svg class="lg:block hidden w-4 h-4 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </h2>
                            <div class="absolute lg:block hidden left-1/2 -translate-x-1/2 mt-2 w-72 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 transform origin-top scale-95 group-hover:scale-100 p-2">
                                <div class="relative group/sub">
                                    <a href="#model-DA" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'DA Imagic I Series' : 'Dòng DA Imagic I'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute left-full top-0 w-52 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-Single-Pass" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">Single Pass</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="lg:block hidden">
                        <div class="relative group">
                            <h2>
                                <button id="btn-Direct-to-Fabric" class="menu-button flex items-center gap-2 px-5 py-2.5 text-base font-bold text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                                    <span><?php echo $is_en ? 'Direct to Fabric Printer' : 'Máy in trực tiếp lên vải'; ?></span>
                                    <svg class="lg:block hidden w-4 h-4 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </h2>
                            <div class="absolute lg:block hidden left-1/2 -translate-x-1/2 mt-2 w-72 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 transform origin-top scale-95 group-hover:scale-100 p-2">
                                <div class="relative group/sub">
                                    <a href="#model-Performance" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'Performance Series' : 'Dòng Performance'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute left-full top-0 w-52 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-DA188SL" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA188SL</a>
                                        <a href="#model-DA188SL-POS" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA188SL POS</a>
                                        <a href="#model-DA218SL" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA218SL</a>
                                    </div>
                                </div>
                                <div class="relative group/sub">
                                    <a href="#model-Flagship" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'Flagship Series' : 'Dòng Flagship'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute left-full top-0 w-52 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-DA189S-EVO" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA189S EVO</a>
                                        <a href="#model-DA189RC" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA189RC</a>
                                        <a href="#model-DA219S-EVO" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA219S EVO</a>
                                        <a href="#model-DA219S-COLORS" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA219S COLORS</a>
                                    </div>
                                </div>
                                <div class="relative group/sub">
                                    <a href="#model-Prime" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'Prime Series' : 'Dòng Prime'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute left-full top-0 w-52 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-DA208S-EVO" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA208S EVO</a>
                                        <a href="#model-DA208S-COLORS" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA208S COLORS</a>
                                        <a href="#model-DA268S-COLORS" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA268S COLORS</a>
                                    </div>
                                </div>
                                <div class="relative group/sub">
                                    <a href="#model-Prime-Online" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'Prime Series-Online Sizing' : 'Dòng Prime - Hồ vải trực tuyến'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute left-full top-0 w-72 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-DA208S-EVO-Online-Sizing" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA208S EVO Online Sizing</a>
                                        <a href="#model-DA208S-COLORS-Online-Sizing" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA208S COLORS Online Sizing</a>
                                        <a href="#model-DA268S-COLORS-Online-Sizing" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA268S COLORS Online Sizing</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="lg:block hidden">
                        <div class="relative group">
                            <h2>
                                <button id="btn-Online-Sizing-Flatbed-Screen" class="menu-button flex items-center gap-2 px-5 py-2.5 text-base font-bold text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="true">
                                    <span><?php echo $is_en ? 'Online Sizing Flatbed Screen + Digital Printer Series' : 'In lụa phẳng + Kỹ thuật số (Online Sizing)'; ?></span>
                                    <svg class="lg:block hidden w-4 h-4 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </h2>
                            <div class="absolute lg:block hidden left-1/2 -translate-x-1/2 mt-2 w-72 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 transform origin-top scale-95 group-hover:scale-100 p-2">
                                <div class="relative group/sub">
                                    <a href="#model-Online-Digital" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'Online Sizing Flatbed Screen + Digital Printer Series' : 'Dòng In lụa phẳng + Kỹ thuật số'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute left-full top-0 w-52 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-DA18FS-Hybrid" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA18FS Hybrid</a>
                                        <a href="#model-DA228FS-Hybrid" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA228FS Hybrid</a>
                                        <a href="#model-DA268FS-Hybrid" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA268FS Hybrid</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="lg:block hidden">
                        <div class="relative group">
                            <h2>
                                <button id="btn-Dye-Sublimation" class="menu-button flex items-center gap-2 px-5 py-2.5 text-base font-bold text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                                    <span><?php echo $is_en ? 'Dye Sublimation Printer' : 'Máy in chuyển nhiệt thăng hoa'; ?></span>
                                    <svg class="lg:block hidden w-4 h-4 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </h2>
                            <div class="absolute lg:block hidden left-1/2 -translate-x-1/2 mt-2 w-72 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 transform origin-top scale-95 group-hover:scale-100 p-2">
                                <div class="relative group/sub">
                                    <a href="#model-Dye-sublimation" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'Dye-sublimation Printer Series' : 'Dòng máy in chuyển nhiệt thăng hoa'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute left-full top-0 w-52 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-DA182T" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA182T Series</a>
                                        <a href="#model-DA182TL" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA182TL</a>
                                        <a href="#model-DA186T-PLUS" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA186T PLUS</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="lg:block hidden">
                        <div class="relative group">
                            <h2>
                                <button id="btn-hybrid-printer" class="menu-button flex items-center gap-2 px-5 py-2.5 text-base font-bold text-gray-800 bg-white rounded-lg shadow-sm hover:bg-orange-500 hover:text-white hover:shadow-lg transition-all duration-200" aria-expanded="false">
                                    <span><?php echo $is_en ? 'Hybrid Printer' : 'Máy in lai (Hybrid)'; ?></span>
                                    <svg class="lg:block hidden w-4 h-4 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </h2>
                            <div class="absolute lg:block hidden right-0 w-72 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 transform origin-top-right scale-95 group-hover:scale-100 p-2">
                                <div class="relative group/sub">
                                    <a href="#model-DA066M-Series" class="scroll-link flex justify-between items-center px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors"><span><?php echo $is_en ? 'DA066M Series' : 'Dòng DA066M'; ?></span><span class="text-xs">›</span></a>
                                    <div class="absolute right-full top-0 w-52 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 p-2">
                                        <a href="#model-DA066M-Series" class="scroll-link block px-3 py-2.5 text-gray-700 hover:bg-orange-500 hover:text-white rounded-lg transition-colors">DA066M-Series</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Category Panels -->
            <div>
                <!-- Single-Pass -->
                <div data-menu-button-id="btn-Single-Pass" class="scroll-mt-[150px] product-category-container" style="display: none;">
                    <h3 id="model-DA" class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'DA Imagic I Series Single Pass Printers' : 'Máy in Single Pass dòng DA Imagic I'; ?></h3>
                    <div id="model-Single-Pass" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA Imagic I Series</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Single Pass Digital Textile Printer' : 'Máy in dệt kỹ thuật số Single Pass'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4">
                                        <div class="text-base font-bold text-gray-800">
                                            <p class="font-bold mb-2"><?php echo $is_en ? 'Printhead' : 'Đầu in'; ?></p>
                                            <p class="text-xl text-[#f36f2f]"><?php echo $is_en ? '384 pcs Kyocera industrial printhead' : '384 đầu in công nghiệp Kyocera'; ?></p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4">
                                        <div class="text-base font-bold text-gray-800">
                                            <p class="font-bold mb-2"><?php echo $lbl_speed; ?></p>
                                            <p class="text-xl text-[#f36f2f]">100 m/min</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4">
                                        <div class="text-base font-bold text-gray-800">
                                            <p class="font-bold mb-2"><?php echo $lbl_width; ?></p>
                                            <p class="text-xl text-[#f36f2f]">2600mm</p>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $is_en ? 'jacquard, embroidery, sequins, lace, and silk fabrics.' : 'vải jacquard, vải thêu, kim sa, ren và vải lụa.'; ?></p>
                                <a href="https://www.hprt.com/Product/Single-Pass-Digital-Textile-Printer-DA-Imagic-I-Series.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'Single-Pass.png'); ?>" alt="Single Pass Digital Textile Printer" class="object-contain w-full h-full rounded-lg">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Direct to Fabric Printer -->
                <div data-menu-button-id="btn-Direct-to-Fabric" class="product-category-container" style="display: none;">
                    <h3 id="model-Performance" class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'Performance Series Direct to Fabric Printers' : 'Máy in trực tiếp lên vải dòng Performance'; ?></h3>

                    <div id="model-DA188SL" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA188SL</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số trực tiếp băng tải'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 16 pcs | 2 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:540</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/Pretreament-online-Conveying-belt-Direct-to-Fabric-Digital-Textile-Printer-DA188SL-Pro-MAX.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA188SL.png'); ?>" alt="Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA188SL-POS" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA188SL POS</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Positioning Printing Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải định vị họa tiết'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 16 pcs | 2 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:540</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/Position-Printing-Machine-DA188SLPOS.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA188SL-POS.png'); ?>" alt="Positioning Printing Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA218SL" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA218SL</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số trực tiếp băng tải'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 16 pcs | 2 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:540</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2100mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/Conveying-belt-Digital-Direct-to-fabric-Printer-DA218SL.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA218SL.png'); ?>" alt="Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <h3 id="model-Flagship" class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'Flagship Series' : 'Dòng Flagship'; ?></h3>

                    <div id="model-DA189S-EVO" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA189S EVO</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 32 pcs | 4 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:960</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-speed-Conveying-belt-Direct-to-Fabric-Digital-Textile-Printer-HPRT-DA189S-EVO-Series.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA189S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA189RC" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA189RC</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 32 pcs | 4 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">600*600dpi | 1pass:1429</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-Speed-Conveying-Belt-Digital-Direct-To-Fabric-Printer-DA189RC.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA189S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA219S-EVO" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA219S EVO</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 32 pcs | 4 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:960</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2100mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/Hanin-High-speed-Conveying-belt-Digital-Direct-to-fabric-Printer-DA219S-EVO.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA189S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA219S-COLORS" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA219S COLORS</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 48 pcs | 4 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:960</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2100mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-Speed-Conveying-Belt-Digital-Direct-To-Fabric-Printer-DA219S-COLORS.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA189S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <h3 id="model-Prime" class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'Prime Series' : 'Dòng Prime'; ?></h3>

                    <div id="model-DA208S-EVO" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA208S EVO</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 64 pcs | 8 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:1840</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-speed-Conveying-belt-Direct-to-Fabric-Digital-Textile-Printer-HPRT-DA208S-EVO-Series.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA208S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA208S-COLORS" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA208S COLORS</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 96 pcs | 8 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:1840</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-Speed-Conveying-Belt-Digital-Direct-To-Fabric-Printer-DA208S-COLORS.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA208S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA268S-COLORS" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA268S COLORS</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 96 pcs | 8 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:2463</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2600mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-speed-Digital-Direct-To-Fabric-Printer-DA268SCOLORS.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA268S-COLORS.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <h3 id="model-Prime-Online" class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'Prime Series-Online Sizing' : 'Dòng Prime - Hồ vải trực tuyến'; ?></h3>

                    <div id="model-DA208S-EVO-Online-Sizing" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA208S EVO Online Sizing</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 64 pcs | 8 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:1840</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-Speed-Conveying-Belt-Digital-Direct-To-Fabric-Printer-DA208S-EVO-On-line-Sizing.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA208S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA208S-COLORS-Online-Sizing" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA208S COLORS Online Sizing</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 96 pcs | 8 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:1840</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-Speed-Conveying-Belt-Digital-Direct-To-Fabric-Printer-DA208S-COLORS-On-line-Sizing.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA208S-EVO.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA268S-COLORS-Online-Sizing" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA268S COLORS Online Sizing</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'High-speed Conveying-belt Digital Direct-to-fabric Printer' : 'Máy in vải kỹ thuật số băng tải tốc độ cao'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 96 pcs | 8 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:2463</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2600mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/High-Speed-Conveying-Belt-Digital-Direct-To-Fabric-Printer-DA268S-EVO-On-line-Sizing.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA268S-COLORS.png'); ?>" alt="High-speed Conveying-belt Digital Direct-to-fabric Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Online Sizing Flatbed Screen + Digital Printer Series -->
                <div data-menu-button-id="btn-Online-Sizing-Flatbed-Screen" class="product-category-container" style="display: none;">
                    <h3 id="model-Online-Digital" class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'Online Sizing Flatbed Screen + Digital Printer Series' : 'Dòng máy in lụa phẳng kết hợp kỹ thuật số (Online Sizing)'; ?></h3>

                    <div id="model-DA18FS-Hybrid" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA18FS Hybrid</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Online Sizing Flatbed Screen + Digital Printer' : 'Máy in lụa phẳng hồ trực tuyến + Kỹ thuật số'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 64 pcs | 8 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:1920</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2000mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/Online-Sizing-Flat-Bed-Screen-Digital-Textile-Printer-DA18FS-Hybrid.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA18FS-HYBRID.png'); ?>" alt="Online Sizing Flatbed Screen + Digital Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA228FS-Hybrid" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA228FS Hybrid</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Online Sizing Flatbed Screen + Digital Printer' : 'Máy in lụa phẳng hồ trực tuyến + Kỹ thuật số'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Dimatix | 105 pcs | 15 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*400dpi | 1pass:1916</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2300mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/Online-Sizing-Flatbed-Screen-Digital-Printer-DA228FS-Hybrid.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA18FS-HYBRID.png'); ?>" alt="Online Sizing Flatbed Screen + Digital Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div id="model-DA268FS-Hybrid" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                        <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                            <div class="w-full lg:w-1/2 order-2 md:order-1">
                                <p class="text-lg font-bold text-orange-500">DA268FS Hybrid</p>
                                <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Online Sizing Flatbed Screen + Digital Printer' : 'Máy in lụa phẳng hồ trực tuyến + Kỹ thuật số'; ?></h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 96 pcs | 12 rows</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">508*600dpi | 1pass:3432</p></div></div>
                                    <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">2650mm</p></div></div>
                                </div>
                                <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_woven; ?></p>
                                <a href="https://www.hprt.com/Product/Online-Sizing-Flatbed-Screen-Digital-Printer-DA268FS-Hybrid.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                            </div>
                            <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                <img src="<?php echo esc_url($img_base . 'DA268S-COLORS.png'); ?>" alt="Online Sizing Flatbed Screen + Digital Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dye-sublimation Section -->
                <div data-menu-button-id="btn-Dye-Sublimation" class="scroll-mt-[150px] product-category-container" style="display: none;">
                    <h3 id="model-Dye-sublimation" class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'Dye-sublimation Printer Series' : 'Dòng máy in chuyển nhiệt thăng hoa'; ?></h3>
                    <div class="space-y-16">
                        <div id="model-DA182T" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                            <div class="flex flex-col lg:flex-row items-center gap-8">
                                <div class="w-full lg:w-1/2 order-2 md:order-1">
                                    <p class="text-lg font-bold text-orange-500">DA182T Series</p>
                                    <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Dye-sublimation Printer' : 'Máy in chuyển nhiệt thăng hoa'; ?></h4>
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 16 pcs | 2 rows</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">600*1800dpi | 3pass: 500</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">600*900</p><p class="text-sm text-[#f36f2f]"><?php echo $lbl_tailor; ?></p></div></div>
                                    </div>
                                    <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_cut_piece; ?></p>
                                    <a href="https://www.hprt.com/Product/High-Speed-Sublimation-Digital-Textile-Printer.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                                </div>
                                <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                    <img src="<?php echo esc_url($img_base . 'DA182T.png'); ?>" alt="Dye-sublimation Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                                </div>
                            </div>
                        </div>

                        <div id="model-DA182TL" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                            <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                                <div class="w-full lg:w-1/2 order-2 md:order-1">
                                    <p class="text-lg font-bold text-orange-500">DA182TL</p>
                                    <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Dye-sublimation Printer' : 'Máy in chuyển nhiệt thăng hoa'; ?></h4>
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 16 pcs | 2 rows</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">600*1800dpi | 3pass: 500</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">600*900</p><p class="text-sm text-[#f36f2f]"><?php echo $lbl_tailor; ?></p></div></div>
                                    </div>
                                    <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_cut_piece; ?></p>
                                    <a href="https://www.hprt.com/Product/High-Speed-Roll-to-Roll-Dye-Sublimation-Digital-Textile-Printer-DA182TL.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                                </div>
                                <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                    <img src="<?php echo esc_url($img_base . 'DA182T.png'); ?>" alt="Dye-sublimation Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                                </div>
                            </div>
                        </div>

                        <div id="model-DA186T-PLUS" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                            <div class="flex flex-col lg:flex-row-reverse items-center gap-8">
                                <div class="w-full md:w-1/2 order-1 md:order-2">
                                    <p class="text-lg font-bold text-orange-500">DA186T PLUS</p>
                                    <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Dye-sublimation Printer' : 'Máy in chuyển nhiệt thăng hoa'; ?></h4>
                                    <p class="text-gray-600 mt-3 mb-6"><?php echo $is_en
                                        ? 'Integrates oval screen printing and digital printing for maximum productivity.'
                                        : 'Kết hợp in lụa bàn xoay oval và in kỹ thuật số nhằm đạt năng suất tối đa.'; ?></p>
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 24 pcs | 4 rows</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">400*600dpi | 1pass：1120</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">1850mm</p></div></div>
                                    </div>
                                    <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $is_en ? 'Heat transfer paper,woodgrained paper,film,wallpaper' : 'Giấy chuyển nhiệt, giấy vân gỗ, màng film, giấy dán tường'; ?></p>
                                    <a href="https://www.hprt.com/Product/High-speed-Roll-to-Roll-Dye-Sublimation-Digital-Textile-Printer-DA186T-Plus.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                                </div>
                                <div class="w-full md:w-1/2 p-4">
                                    <img src="<?php echo esc_url($img_base . 'DA186T-PLUS.png'); ?>" alt="Dye-sublimation Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hybrid Printer Section -->
                <div data-menu-button-id="btn-hybrid-printer" class="scroll-mt-[150px] product-category-container" style="display: none;">
                    <h3 class="scroll-mt-[150px] text-2xl font-bold text-gray-900 mb-10 relative pb-4 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-16 after:h-1 after:bg-orange-500 after:rounded-full"><?php echo $is_en ? 'Hybrid Printers' : 'Máy in lai (Hybrid)'; ?></h3>
                    <div class="space-y-16">
                        <div id="model-DA066M-Series" class="scroll-mt-[150px] overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl mb-12 p-8 lg:p-12">
                            <div class="flex flex-col lg:flex-row items-center gap-8">
                                <div class="w-full lg:w-1/2 order-2 md:order-1">
                                    <p class="text-lg font-bold text-orange-500">DA066M Series</p>
                                    <h4 class="text-xl lg:text-2xl font-bold text-gray-800 mt-1 mb-6"><?php echo $is_en ? 'Hybrid Digital Textile Printer' : 'Máy in dệt kỹ thuật số lai (Hybrid)'; ?></h4>
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_printhead_qr; ?></p><p class="text-xl text-[#f36f2f]">Kyocera | 16 pcs | 2 rows</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_speed; ?></p><p class="text-xl text-[#f36f2f]">600*1800dpi | 3pass:500</p></div></div>
                                        <div class="flex items-start gap-2 bg-orange-50/80 rounded-xl shadow-sm p-4"><div class="text-base font-bold text-gray-800"><p class="font-bold mb-2"><?php echo $lbl_width; ?></p><p class="text-xl text-[#f36f2f]">600*900</p><p class="text-sm text-[#f36f2f]"><?php echo $lbl_tailor; ?></p></div></div>
                                    </div>
                                    <p class="text-gray-800 mb-8"><span class="font-semibold"><?php echo $lbl_substrates; ?></span> <?php echo $lbl_cut_piece; ?></p>
                                    <a href="https://www.hprt.com/Product/Hybrid-Digital-Textile-Printer.html" target="_blank" rel="noopener" class="inline-block bg-orange-500 text-white font-semibold px-6 py-3 rounded-full hover:bg-orange-600 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $lbl_learn_more; ?></a>
                                </div>
                                <div class="w-full lg:w-1/2 bg-gray-50 p-8 rounded-lg order-1 md:order-2">
                                    <img src="<?php echo esc_url($img_base . 'DA066M.png'); ?>" alt="Hybrid Digital Textile Printer" class="object-contain w-full h-full rounded-lg" loading="lazy">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="core-strengths" class="bg-gray-100 py-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800"><?php echo $is_en ? 'Why Choose Hanin Fabric Printing Machine' : 'Tại sao chọn máy in vải Hanin (HPRT)?'; ?></h2>
                <p class="mt-2 text-lg text-gray-600 max-w-7xl mx-auto"><?php echo $is_en
                    ? 'Our technology is built on four pillars designed to maximize your output, quality, and profitability.'
                    : 'Công nghệ của chúng tôi được xây dựng trên bốn trụ cột nhằm tối đa hóa sản lượng, chất lượng và lợi nhuận cho doanh nghiệp.'; ?></p>
                <div class="mt-4 w-20 h-1 bg-orange-500 mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mt-12">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="relative h-48 w-full">
                        <img class="w-full h-full object-cover" src="<?php echo esc_url($img_base . 'choose-1.png'); ?>" alt="Fabric coming out of a high-speed textile printer" loading="lazy">
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800"><?php echo $is_en ? 'Extreme Productivity' : 'Năng suất vượt trội'; ?></h3>
                        <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
                            <li><strong><?php echo $is_en ? 'Ultra-Fast Output:' : 'Tốc độ siêu nhanh:'; ?></strong> <?php echo $is_en ? 'Speeds up to 100 m/min to meet demanding deadlines.' : 'Đạt tới 100 m/phút đáp ứng các đơn hàng gấp.'; ?></li>
                            <li><strong><?php echo $is_en ? 'Smart Scheduling:' : 'Điều phối thông minh:'; ?></strong> <?php echo $is_en ? 'Boosts effective production capacity by up to 30%.' : 'Tăng năng lực sản xuất thực tế lên đến 30%.'; ?></li>
                            <li><strong><?php echo $is_en ? 'Reduced Downtime:' : 'Giảm thời gian dừng máy:'; ?></strong> <?php echo $is_en ? 'Ensures continuous, uninterrupted operation.' : 'Đảm bảo vận hành liên tục không gián đoạn.'; ?></li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="relative h-48 w-full">
                        <img class="w-full h-full object-cover" src="<?php echo esc_url($img_base . 'choose-2.png'); ?>" alt="Close-up of industrial-grade printer machinery" loading="lazy">
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800"><?php echo $is_en ? 'Rock-Solid Stability' : 'Độ ổn định bền bỉ'; ?></h3>
                        <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
                            <li><strong><?php echo $is_en ? 'Rugged Design:' : 'Kết cấu chắc chắn:'; ?></strong> <?php echo $is_en ? 'Reduces shutdown possibility by around 90%.' : 'Giảm nguy cơ dừng máy ngoài ý muốn khoảng 90%.'; ?></li>
                            <li><strong><?php echo $is_en ? 'Stable Ink System:' : 'Hệ thống mực ổn định:'; ?></strong> <?php echo $is_en ? 'Prevents clogging and ensures color consistency.' : 'Chống nghẹt đầu phun và giữ màu sắc đồng nhất.'; ?></li>
                            <li><strong><?php echo $is_en ? 'Long-Life Printheads:' : 'Đầu in tuổi thọ cao:'; ?></strong> <?php echo $is_en ? 'Operate reliably for 3-5 years with automated cleaning.' : 'Vận hành bền bỉ 3–5 năm nhờ cơ chế vệ sinh tự động.'; ?></li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="relative h-48 w-full">
                        <img class="w-full h-full object-cover" src="<?php echo esc_url($img_base . 'choose-3.png'); ?>" alt="Vibrantly colored and detailed printed textile" loading="lazy">
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800"><?php echo $is_en ? 'Precision Image Quality' : 'Chất lượng hình ảnh sắc nét'; ?></h3>
                        <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
                            <li><strong><?php echo $is_en ? 'Accurate Color:' : 'Màu sắc chính xác:'; ?></strong> <?php echo $is_en ? 'Achieves ~98% Pantone color matching for true brand colors.' : 'Đạt ~98% chuẩn màu Pantone cho thương hiệu.'; ?></li>
                            <li><strong><?php echo $is_en ? 'AI-Powered System:' : 'Công nghệ AI:'; ?></strong> <?php echo $is_en ? 'Intelligently restores artwork to its original intent.' : 'Tái tạo thông minh chi tiết và sắc độ bản thiết kế gốc.'; ?></li>
                            <li><strong><?php echo $is_en ? 'Exquisite Detail:' : 'Chi tiết tinh xảo:'; ?></strong> <?php echo $is_en ? 'Captures the finest lines and gradients with 5pl droplets.' : 'Hạt mực siêu mịn 5pl cho đường nét và dải chuyển màu mượt mà.'; ?></li>
                        </ul>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="relative h-48 w-full">
                        <img class="w-full h-full object-cover" src="<?php echo esc_url($img_base . 'choose-4.png'); ?>" alt="Eco-friendly ink bottles with green leaf accent" loading="lazy">
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800"><?php echo $is_en ? 'Low Cost & Green Manufacturing' : 'Chi phí thấp & Sản xuất xanh'; ?></h3>
                        <ul class="mt-3 space-y-2 text-gray-600 list-disc list-inside">
                            <li><strong><?php echo $is_en ? 'Resource Saving:' : 'Tiết kiệm tài nguyên:'; ?></strong> <?php echo $is_en ? 'Saves up to 90% water and 20% ink vs. traditional methods.' : 'Tiết kiệm tới 90% nước và 20% mực so với in truyền thống.'; ?></li>
                            <li><strong><?php echo $is_en ? 'Eco-Certified Inks:' : 'Mực in đạt chuẩn xanh:'; ?></strong> <?php echo $is_en ? 'OEKO-TEX® certified inks for zero-pollution production.' : 'Mực đạt chứng nhận OEKO-TEX® thân thiện môi trường.'; ?></li>
                            <li><strong><?php echo $is_en ? 'Low Maintenance:' : 'Bảo trì tối giản:'; ?></strong> <?php echo $is_en ? 'Reduces the replacement frequency of consumable parts.' : 'Giảm tần suất thay thế linh kiện tiêu hao.'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INK Section -->
    <div class="bg-white py-12">
        <div class="max-w-[1560px] mx-auto px-6">
            <div class="text-center">
                <h2 class="text-2xl lg:text-3xl font-bold"><?php echo $is_en ? 'Digital Inkjet Printing Ink' : 'Mực in phun dệt kỹ thuật số'; ?></h2>
                <div class="w-20 h-1 bg-orange-500 mx-auto mt-2 mb-4"></div>
                <p class="max-w-7xl mx-auto text-gray-600"><?php echo $is_en
                    ? 'Hanin supplies various types of digital textile printing inks for different types of fabrics to bring in more quality.'
                    : 'Hanin cung cấp đa dạng dòng mực in vải kỹ thuật số chuyên biệt cho từng chất liệu vải nhằm mang lại chất lượng bản in tối ưu.'; ?></p>
            </div>
            <div class="md:flex md:items-center md:space-x-8 mt-8">
                <div class="md:w-1/2">
                    <img src="<?php echo esc_url($img_base . 'ink.png'); ?>" alt="ink" class="rounded-lg shadow-md" loading="lazy">
                </div>
                <div class="mt-6 md:mt-0 md:w-1/2 pl-0 md:pl-8">
                    <ul class="space-y-3 text-lg text-gray-700">
                        <li class="flex items-center"><span class="text-orange-500 mr-3 text-xl">●</span><?php echo $is_en ? 'Reactive Ink' : 'Mực hoạt tính (Reactive Ink)'; ?></li>
                        <li class="flex items-center"><span class="text-orange-500 mr-3 text-xl">●</span><?php echo $is_en ? 'Acid Ink' : 'Mực axit (Acid Ink)'; ?></li>
                        <li class="flex items-center"><span class="text-orange-500 mr-3 text-xl">●</span><?php echo $is_en ? 'Pigment Ink' : 'Mực Pigment'; ?></li>
                        <li class="flex items-center"><span class="text-orange-500 mr-3 text-xl">●</span><?php echo $is_en ? 'Direct-to-Garment Pigment Ink' : 'Mực Pigment in trực tiếp lên áo (DTG)'; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Applications Section -->
    <div class="bg-gray-800 py-12 text-gray-100">
        <div class="max-w-[1560px] mx-auto px-6">
            <div class="text-center">
                <h2 class="text-2xl lg:text-3xl font-bold"><?php echo $is_en ? 'Applications of Digital Fabric Printers' : 'Ứng dụng của máy in vải kỹ thuật số'; ?></h2>
                <div class="w-20 h-1 bg-orange-500 mx-auto mt-2 mb-4"></div>
                <p class="max-w-3xl mx-auto"><?php echo $is_en
                    ? 'Hanin full range of fabric printing machines for extensive applications.'
                    : 'Dòng máy in vải toàn diện của Hanin đáp ứng đa dạng lĩnh vực sản xuất.'; ?></p>
            </div>
            <div class="md:flex md:items-center md:space-x-8 mt-8">
                <div class="md:w-1/2">
                    <img src="<?php echo esc_url($img_base . 'Applications.png'); ?>" alt="Applications" class="rounded-lg shadow-md" loading="lazy">
                </div>
                <div class="mt-6 md:mt-0 md:w-1/2 pl-0 md:pl-8">
                    <?php if ($is_en) : ?>
                    <ul class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-3 text-lg">
                        <li>Bags</li><li>Beachwear</li><li>Denim &amp; Jeans</li><li>Dresses</li><li>Fabrics</li><li>Furniture</li><li>Jackets</li><li>Leggings &amp; Pants</li><li>Pillows</li><li>Suits</li><li>T-shirts</li><li>Tops</li><li>Upholstery</li>
                    </ul>
                    <?php else : ?>
                    <ul class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-3 text-lg">
                        <li>Túi xách</li><li>Đồ đi biển</li><li>Vải Denim &amp; Jeans</li><li>Váy đầm</li><li>Vải cuộn</li><li>Nội thất</li><li>Áo khoác</li><li>Quần legging &amp; Quần dài</li><li>Gối &amp; Chăn ga</li><li>Vest / Suit</li><li>Áo thun</li><li>Áo thời trang</li><li>Vải bọc sofa</li>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Videos Section -->
    <div class="bg-white py-12">
        <div class="max-w-[1560px] mx-auto px-6">
            <div class="text-center">
                <h2 class="text-2xl lg:text-3xl font-bold"><?php echo $is_en ? 'Watch Hanin Fabric Printing Equipment Videos' : 'Video vận hành thiết bị in vải Hanin'; ?></h2>
                <div class="w-20 h-1 bg-orange-500 mx-auto mt-2 mb-4"></div>
            </div>
            <div class="mt-8">
                <div class="aspect-video shadow-lg rounded-lg overflow-hidden">
                    <iframe src="https://www.youtube.com/embed/FEKr7e5CVWE" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="w-full h-full"></iframe>
                </div>
                <div class="grid md:grid-cols-3 gap-8 mt-8">
                    <div class="aspect-video shadow-lg rounded-lg overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/ZjR8SE4bN90" title="YouTube video player" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                    </div>
                    <div class="aspect-video shadow-lg rounded-lg overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/HBG4adfVDdo" title="YouTube video player" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                    </div>
                    <div class="aspect-video shadow-lg rounded-lg overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/9guYmhefneo" title="YouTube video player" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Us Section -->
    <div id="CONTACT" class="bg-gray-800 text-gray-100 py-12">
        <div class="max-w-[1560px] mx-auto px-6 text-center">
            <h2 class="text-2xl lg:text-3xl font-bold"><?php echo $is_en ? 'Talk to Digital Textile Printing Machine Experts Today' : 'Trao đổi ngay với chuyên gia máy in dệt kỹ thuật số'; ?></h2>
            <div class="w-20 h-1 bg-orange-500 mx-auto mt-2 mb-4"></div>
            <div class="mt-8">
                <a href="#inquiry-form" class="inline-block px-8 py-3 bg-orange-500 text-white font-semibold rounded-md hover:bg-orange-600 hover:text-white transition shadow-md hover:shadow-lg transform hover:-translate-y-1"><?php echo $is_en ? 'Contact Us' : 'Liên hệ tư vấn'; ?></a>
            </div>
        </div>
    </div>

    <!-- Success Cases & Blog Section -->
    <div class="bg-white py-12">
        <div class="max-w-[1560px] mx-auto px-6">
            <?php
            $case_query = new WP_Query([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 2,
                'category_name'  => $is_en ? 'news-en' : 'tin-tuc',
                'lang'           => $is_en ? 'en' : 'vi',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ]);
            if ($case_query->have_posts()) :
            ?>
            <div class="text-center">
                <h2 class="text-2xl lg:text-3xl font-bold"><?php echo $is_en ? 'Success Cases' : 'Dự án tiêu biểu'; ?></h2>
                <div class="w-20 h-1 bg-orange-500 mx-auto mt-2 mb-4"></div>
            </div>
            <div class="space-y-8 mt-8 mx-auto">
                <?php while ($case_query->have_posts()) : $case_query->the_post();
                    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    if (!$thumb) {
                        $thumb = $img_base . 'Textile-printing.jpg';
                    }
                    $excerpt = get_the_excerpt();
                    if (!$excerpt) {
                        $excerpt = wp_trim_words(wp_strip_all_tags(get_the_content()), 36);
                    }
                ?>
                <a href="<?php echo esc_url(get_permalink()); ?>" class="block bg-white rounded-lg shadow-md overflow-hidden md:flex hover:shadow-xl transition">
                    <img class="w-full md:w-1/3 h-48 md:h-auto object-cover" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                    <div class="p-6">
                        <h3 class="font-bold text-xl"><?php echo esc_html(get_the_title()); ?></h3>
                        <p class="mt-2 text-gray-600"><?php echo esc_html($excerpt); ?></p>
                        <div class="mt-4 text-orange-500 font-semibold"><?php echo $lbl_learn_more; ?> →</div>
                    </div>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <?php endif; ?>

            <?php
            $featured_query = new WP_Query([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 4,
                'category_name'  => $is_en ? 'featured-articles' : 'bai-viet-noi-bat',
                'lang'           => $is_en ? 'en' : 'vi',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ]);
            if ($featured_query->have_posts()) :
            ?>
            <div class="text-center mt-16">
                <h2 class="text-2xl lg:text-3xl font-bold"><?php echo $is_en ? 'Featured Blog Articles' : 'Bài viết nổi bật'; ?></h2>
                <div class="w-20 h-1 bg-orange-500 mx-auto mt-2 mb-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mt-8 text-left mx-auto">
                <?php while ($featured_query->have_posts()) : $featured_query->the_post();
                    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                    if (!$thumb) {
                        $thumb = $img_base . 'Digital Fabric Printers.jpg';
                    }
                ?>
                <a href="<?php echo esc_url(get_permalink()); ?>" class="bg-gray-50 rounded-lg shadow-md overflow-hidden flex flex-col items-center hover:shadow-xl transition group">
                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="w-full h-48 object-cover" loading="lazy">
                    <div class="p-6 flex-grow flex flex-col justify-between w-full">
                        <h3 class="font-bold"><?php echo esc_html(get_the_title()); ?></h3>
                        <span class="mt-4 inline-block text-center px-4 py-2 bg-orange-500 text-white font-semibold rounded-md group-hover:bg-orange-600 transition"><?php echo $lbl_learn_more; ?></span>
                    </div>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-gray-50 py-12">
        <div class="max-w-[1560px] mx-auto px-6">
            <div class="text-center">
                <h2 class="text-2xl lg:text-3xl font-bold"><?php echo $is_en ? 'FAQ' : 'Câu hỏi thường gặp (FAQ)'; ?></h2>
                <div class="w-20 h-1 bg-orange-500 mx-auto mt-2 mb-4"></div>
            </div>
            <div class="mt-8 space-y-2">
                <?php if ($is_en) : ?>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>1. How to print on textile/fabric?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>Printing on textile/fabric involves several key steps, each crucial to achieving a high-quality final product. The process can vary depending on the printing technique used, but here's a general overview of the typical methods:</p>
                            <h3 class="font-bold text-gray-700">1. Choose the Printing Method</h3>
                            <p><strong>Screen Printing:</strong> Ideal for high-volume orders, this method involves creating a stencil (screen) and then using it to apply layers of ink on the textile surface. It can be less economical for small runs due to its time-consuming setup, limited color options, reduced detail capability, and environmental concerns.</p>
                            <p><strong>Digital Textile Printing (DTG):</strong> Best for intricate designs and small to medium batches, this method uses inkjet technology to print designs directly onto the fabric.</p>
                            <p><strong>Dye Sublimation:</strong> Suitable for polyester and polymer-coated substrates, this method prints the design onto a special paper and then transfers it to the textile using heat.</p>
                            <h4 class="font-bold text-gray-700">2. Select the Fabric</h4>
                            <p>Different fabrics react differently to various printing methods. For instance, cotton is well-suited for DTG, while polyester works best with dye sublimation.</p>
                            <h4 class="font-bold text-gray-700">3. Prepare the Design</h4>
                            <p>Create or select a design, ensuring it's in the correct format and resolution for the chosen printing method.</p>
                            <h4 class="font-bold text-gray-700">4. Pretreat the Fabric (if necessary)</h4>
                            <p>Some methods, like DTG, require pretreating the fabric to ensure ink adherence and color vibrancy.</p>
                            <h4 class="font-bold text-gray-700">5. Print the Design</h4>
                            <p><strong>Screen Printing:</strong> Push ink through the stencil onto the fabric in layers.</p>
                            <p><strong>DTG:</strong> Load the fabric into the printer, and the machine prints the design directly.</p>
                            <p><strong>Dye Sublimation:</strong> Print the design onto transfer paper, then use a heat press to transfer it onto the fabric.</p>
                            <h4 class="font-bold text-gray-700">6. Dry and Cure the Print</h4>
                            <p>Ensure the ink is properly dried and set, which may involve heat curing or air drying, depending on the printing method.</p>
                            <h4 class="font-bold text-gray-700">7. Finishing Touches</h4>
                            <p>This includes any additional processes like washing, steaming, or applying treatments to set the print and ensure durability.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>2. What's digital textile printing?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>Digital textile fabric printing or digital fabric printing, a process using inkjet technology, prints high-quality designs with vibrant colors on various fabrics. Unlike traditional printing methods, digital printing is suitable for small to large production runs.</p>
                            <h4 class="font-bold text-gray-700">The general process of Digital Textile Printing</h4>
                            <h4 class="font-bold text-gray-700">Step 1: Fabric Pretreatment</h4>
                            <p>Before printing, the fabric is treated with a solution to enhance dye absorption.</p>
                            <h4 class="font-bold text-gray-700">Step 2: Digital Printing</h4>
                            <p>The fabric is fed through a digital textile printer, which precisely sprays dye onto it in tiny droplets, creating the desired design.</p>
                            <h4 class="font-bold text-gray-700">Step 3: Fixing</h4>
                            <p>After printing, the fabric undergoes a fixing process using steam, dry heat, or pressure. This step ensures the design is permanent and durable.</p>
                            <p>HPRT offers various digital textile printing solutions, including direct-to-fabric printer, DTG printer, dye sublimation printer and hybrid printer.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>3. What's DTG printing?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>DTG, short for Direct-to-Garment, is a specialized method of digital textile printing that directly applies ink to garments using a DTG printer. Unlike other textile printing techniques like heat transfer or dye sublimation, DTG printing integrates the ink directly into the fabric fibers. This integration results in prints that are part of the garment itself, ensuring they don't crack, peel, or distort over time.</p>
                            <p>HPRT’s industrial-grade DTG printing solutions offering unparalleled printing quality, speed, and performance. DA067D is a high-speed DTG printer that prints up to 160 t shirts per hour. DA066M hybrid DTG printer combines the advantages of high productivity of oval machine and digital printing.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>4. What's dye sublimation?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>Dye Sublimation Printing applies images to various materials, such as fabric, paper, or plastic, using a unique heat transfer process. Dye sublimation is known for its high-quality, durable prints with vibrant and sharp images. It's commonly used for apparel, signage, banners, etc, offering a smooth finish with no texture on the surface.</p>
                            <h4 class="font-bold text-gray-700">The dye sublimation process involves two key steps:</h4>
                            <p><strong>Printing on Transfer Paper:</strong> First, graphics are printed onto special transfer paper using a sublimation printer and specific inks. These inks are unique sublimation dyes transferred onto the paper in a liquid gel form, which then dry on high-release inkjet papers.</p>
                            <p><strong>Heat Transfer to Substrate:</strong> The printed transfer paper is then placed onto the substrate and subjected to heat. This heat transforms the solid dye directly into a gas, bypassing the liquid stage, and combines it with pressure to infuse the dye deep into the substrate's fibers. When the heat is removed, the dye reverts to a solid state, completing the process.</p>
                            <p>The result of dye sublimation printing is a permanent, full-color image that is embedded within the substrate, not merely on the surface. This ensures that the print remains vibrant and unaffected by fading or cracking, even after multiple washes.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>5. What does CMYK stand for?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>CMYK, an acronym for Cyan, Magenta, Yellow, and Key (Black), is the foundational color model used in color printing. This subtractive color model operates by reducing various percentages of light to create a wide spectrum of colors. In the CMYK model, colors are formed by overlaying inks on a lighter background, typically white, which subtracts brightness from white light to produce different hues.</p>
                            <h4 class="font-bold text-gray-700">The process works as follows:</h4>
                            <p><strong>Subtractive Process:</strong> CMYK uses the subtractive method where inks mask colors on a white or light background. The ink diminishes the light that would otherwise be reflected.</p>
                            <p><strong>Color Creation:</strong> This model is based on the CMY color model. It creates colors by subtracting the primary colors of light - red, green, and blue. For example, subtracting red from white light yields cyan; subtracting green gives magenta, and blue gives yellow.</p>
                            <p><strong>Black Ink Utilization:</strong> While a mix of cyan, magenta, and yellow can produce black, the CMYK model includes a separate black ink. This is for efficiency (saving ink costs) and quality (achieving deeper, more consistent blacks).</p>
                            <p><strong>Application in Printing:</strong> In printing, CMYK is the standard model for creating a broad range of colors. The varying intensities of these four inks combine to produce a vast array of colors, essential for both digital and traditional printing.</p>
                        </div>
                    </div>
                </div>
                <?php else : ?>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>1. Quy trình in trên vải dệt như thế nào?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>In trên vải dệt gồm nhiều bước quan trọng để đạt chất lượng thành phẩm cao nhất, tùy thuộc vào công nghệ in được lựa chọn:</p>
                            <h3 class="font-bold text-gray-700">1. Chọn phương pháp in</h3>
                            <p><strong>In lụa (Screen Printing):</strong> Phù hợp đơn hàng số lượng rất lớn, nhưng tốn thời gian làm bản in, giới hạn màu sắc và chi tiết nhỏ.</p>
                            <p><strong>In vải kỹ thuật số (DTG / Direct-to-Fabric):</strong> Tối ưu cho họa tiết phức tạp và đơn hàng vừa đến lớn nhờ công nghệ phun trực tiếp lên vải.</p>
                            <p><strong>In chuyển nhiệt thăng hoa (Dye Sublimation):</strong> Phù hợp cho vải polyester, in lên giấy chuyển nhiệt rồi ép nhiệt lên vải.</p>
                            <h4 class="font-bold text-gray-700">2. Chọn loại vải</h4>
                            <p>Mỗi loại vải phù hợp với công nghệ khác nhau: cotton phù hợp in trực tiếp / DTG, còn polyester phù hợp in chuyển nhiệt thăng hoa.</p>
                            <h4 class="font-bold text-gray-700">3. Chuẩn bị file thiết kế</h4>
                            <p>Đảm bảo thiết kế đúng định dạng, hệ màu và độ phân giải chuẩn cho máy in công nghiệp.</p>
                            <h4 class="font-bold text-gray-700">4. Tiền xử lý vải (nếu cần)</h4>
                            <p>Một số dòng vải cần phủ dung dịch tiền xử lý (hồ vải) để tăng độ bám mực và độ rực màu.</p>
                            <h4 class="font-bold text-gray-700">5. Tiến hành in</h4>
                            <p>Nạp vải vào băng tải hoặc cuộn cấp vải của máy in kỹ thuật số để hệ thống đầu phun Kyocera/Dimatix in trực tiếp.</p>
                            <h4 class="font-bold text-gray-700">6. Sấy khô &amp; cố định màu</h4>
                            <p>Sấy nhiệt hoặc hấp hơi (steaming) để mực thấm sâu và bền màu lâu dài.</p>
                            <h4 class="font-bold text-gray-700">7. Hoàn thiện sản phẩm</h4>
                            <p>Giặt hoàn tất, sấy căng và kiểm tra chất lượng trước khi xuất xưởng.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>2. In dệt kỹ thuật số là gì?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>In dệt kỹ thuật số là công nghệ sử dụng đầu phun mực công nghiệp để in trực tiếp họa tiết sắc nét, màu sắc sống động lên nhiều loại vải, phù hợp từ sản xuất mẫu nhỏ đến sản lượng công nghiệp lớn.</p>
                            <h4 class="font-bold text-gray-700">Quy trình chung gồm 3 bước:</h4>
                            <p><strong>Bước 1 - Tiền xử lý vải:</strong> Phủ dung dịch giúp vải hấp thụ mực tốt hơn.</p>
                            <p><strong>Bước 2 - In kỹ thuật số:</strong> Đầu phun phun các giọt mực siêu mịn chính xác theo file thiết kế.</p>
                            <p><strong>Bước 3 - Cố định màu:</strong> Hấp hơi hoặc gia nhiệt để khóa màu bền vững vào sợi vải.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>3. In DTG là gì?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>DTG (Direct-to-Garment) là phương pháp in kỹ thuật số phun mực trực tiếp lên thành phẩm may mặc như áo thun. Mực thấm trực tiếp vào sợi vải nên bề mặt mềm mại, không bong tróc hay nứt vỡ sau nhiều lần giặt.</p>
                            <p>Các giải pháp công nghiệp của HPRT như DA066M Hybrid kết hợp năng suất cao của bàn xoay oval và sự linh hoạt của in kỹ thuật số.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>4. In chuyển nhiệt thăng hoa (Dye Sublimation) là gì?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>In chuyển nhiệt thăng hoa gồm 2 bước: in hình ảnh lên giấy chuyển nhiệt chuyên dụng, sau đó dùng máy ép nhiệt ở nhiệt độ cao để mực chuyển từ thể rắn sang thể khí và thấm sâu vào sợi vải polyester, tạo bản in bền màu, không phai.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item border rounded-lg bg-white shadow-sm overflow-hidden">
                    <button class="faq-title w-full text-left p-5 flex justify-between items-center text-lg font-semibold text-gray-800" onclick="hprtToggleTextileFaq(this)">
                        <span>5. Hệ màu CMYK viết tắt của từ gì?</span>
                        <span class="faq-icon text-xl font-bold text-orange-500">+</span>
                    </button>
                    <div class="faq-content" style="max-height: 0; transition: max-height 0.4s ease-in-out;">
                        <div class="px-5 pt-0 pb-5 space-y-4 text-gray-600">
                            <p>CMYK là viết tắt của Cyan (Xanh lơ), Magenta (Hồng cánh sen), Yellow (Vàng) và Key (Đen) — mô hình màu trừ tiêu chuẩn trong ngành in ấn giúp phối trộn hàng triệu sắc độ chính xác trên nền vật liệu sáng màu.</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Dynamic Inquiry Form -->
    <section id="inquiry-form" class="hprt-textile-inquiry">
        <div class="hprt-textile-inquiry-card">
            <h2><?php echo $is_en ? 'Send an Inquiry Now' : 'Gửi yêu cầu ngay'; ?></h2>
            <p class="hprt-textile-inquiry-sub"><?php echo $is_en
                ? 'Leave your project requirements and our Vietnam engineering team will respond promptly.'
                : 'Vui lòng để lại thông tin yêu cầu, đội ngũ kỹ thuật HPRT Việt Nam sẽ liên hệ hỗ trợ sớm nhất.'; ?></p>

            <form class="hprt-ajax-quote-form" method="post">
                <input type="hidden" name="action" value="hprt_submit_quote">
                <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                <input type="hidden" name="topic" value="<?php echo esc_attr($is_en ? 'Digital Textile Printer Inquiry' : 'Yêu cầu tư vấn Máy in dệt kỹ thuật số'); ?>">

                <div class="hprt-quote-grid">
                    <div class="hprt-quote-field">
                        <label for="textile-fullname"><?php echo $is_en ? 'Full Name *' : 'Họ và tên *'; ?></label>
                        <input id="textile-fullname" type="text" name="full_name" required placeholder="<?php echo esc_attr($is_en ? 'Enter your name' : 'Nhập họ và tên'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="textile-phone"><?php echo $is_en ? 'Phone Number *' : 'Số điện thoại *'; ?></label>
                        <input id="textile-phone" type="tel" name="phone" required placeholder="<?php echo esc_attr($is_en ? 'Enter phone number' : 'Nhập số điện thoại'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="textile-email">Email *</label>
                        <input id="textile-email" type="email" name="email" required placeholder="<?php echo esc_attr($is_en ? 'Enter email address' : 'Nhập địa chỉ email'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="textile-company"><?php echo $is_en ? 'Company Name' : 'Tên công ty'; ?></label>
                        <input id="textile-company" type="text" name="company" placeholder="<?php echo esc_attr($is_en ? 'Optional' : 'Không bắt buộc'); ?>">
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="textile-branch"><?php echo $is_en ? 'Support Branch *' : 'Chi nhánh tiếp nhận *'; ?></label>
                        <select id="textile-branch" name="branch" required>
                            <?php if (function_exists('hprt_vn_render_branch_options')) { hprt_vn_render_branch_options(true); } ?>
                        </select>
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="textile-message"><?php echo $is_en ? 'Message / Requirements *' : 'Nội dung yêu cầu *'; ?></label>
                        <textarea id="textile-message" name="message" rows="4" required placeholder="<?php echo esc_attr($is_en ? 'Enter your requirements...' : 'Nhập nội dung yêu cầu của bạn...'); ?>"></textarea>
                    </div>

                    <div class="hprt-quote-field full" style="align-items: center; margin-top: 6px;">
                        <button type="submit"><?php echo $is_en ? 'Submit' : 'Gửi yêu cầu'; ?></button>
                    </div>
                </div>

                <div class="hprt-ajax-feedback" style="margin-top: 14px; text-align: center;"></div>
            </form>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var allMenuButtons = document.querySelectorAll('#product-module .menu-button');
    var lastActiveButtonId = null;

    function setActiveButton(buttonId) {
        if (buttonId && buttonId !== lastActiveButtonId) {
            allMenuButtons.forEach(function(btn) {
                btn.setAttribute('aria-expanded', 'false');
            });
            document.querySelectorAll('#product-module [id="' + buttonId + '"]').forEach(function(btn) {
                btn.setAttribute('aria-expanded', 'true');
            });
            lastActiveButtonId = buttonId;
        }
    }

    function showCategory(categoryId) {
        document.querySelectorAll('#product-module .product-category-container').forEach(function(category) {
            category.style.display = 'none';
        });
        var targetCategory = document.querySelector('[data-menu-button-id="' + categoryId + '"]');
        if (targetCategory) {
            targetCategory.style.display = 'block';
        }
        setActiveButton(categoryId);
    }

    if (allMenuButtons.length > 0) {
        showCategory(allMenuButtons[0].id);
    }

    allMenuButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            showCategory(button.id);
        });
    });

    document.querySelectorAll('#product-module .scroll-link').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var group = this.closest('.relative.group');
            var parentMenuButton = group ? group.querySelector('.menu-button') : null;
            if (!parentMenuButton) return;
            showCategory(parentMenuButton.id);
            var targetId = this.getAttribute('href').substring(1);
            var targetElement = document.getElementById(targetId);
            setTimeout(function() {
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 100);
        });
    });
});

function hprtToggleTextileFaq(button) {
    var content = button.nextElementSibling;
    var icon = button.querySelector('.faq-icon');
    var isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

    document.querySelectorAll('.hprt-textile-page .faq-content').forEach(function(c) {
        c.style.maxHeight = '0px';
        var otherIcon = c.previousElementSibling.querySelector('.faq-icon');
        if (otherIcon) otherIcon.textContent = '+';
    });

    if (!isOpen) {
        content.style.maxHeight = content.scrollHeight + 'px';
        if (icon) icon.textContent = '−';
    }
}
</script>

<?php get_footer(); ?>
