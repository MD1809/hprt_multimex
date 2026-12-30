<?php
/**
 * Template Name: Consumer Electronics (Điện tử tiêu dùng)
 * Description: Bilingual (VI + EN) Consumer Electronics page matching HPRT layout & sample data, with dynamic header/footer, Polylang language switch, dynamic news query, and dynamic inquiry form.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_en = function_exists('hprt_lang') && hprt_lang() === 'en';
$img_base = get_template_directory_uri() . '/assets/images/consumer/';
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/consumer.css?v=1'); ?>">

<main class="hprt-consumer-page">

    <!-- Hero Banner -->
    <section class="relative flex items-center justify-center text-white w-full aspect-[4/1] mt-[50px] md:mt-[60px]">
        <img src="<?php echo esc_url($img_base . 'HPRT-Consumer-Electronics_1.jpg'); ?>" alt="Modern workspace" class="absolute inset-0 w-full h-full object-cover object-[center_top] md:object-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 text-center">
            <h1 class="text-3xl sm:text-4xl md:text-6xl font-extrabold leading-tight tracking-tighter mb-3 sm:mb-4">
                <?php echo $is_en ? 'Consumer Electronics' : 'Điện tử tiêu dùng'; ?>
            </h1>
            <p class="text-base sm:text-lg md:text-xl text-neutral-200 max-w-2xl sm:max-w-3xl mx-auto px-2">
                <?php echo $is_en
                    ? 'Discover HPRT’s innovative lineup of consumer printers, built for creativity, efficiency, and fun.'
                    : 'Khám phá loạt máy in tiêu dùng sáng tạo của HPRT, được thiết kế cho sự sáng tạo, hiệu quả và niềm vui.'; ?>
            </p>
        </div>
    </section>

    <!-- Product Anchor Navigation -->
    <div id="product-nav" class="bg-white/95 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-5">
            <div class="flex flex-col items-center gap-y-4">
                <h2 class="text-2xl font-bold text-neutral-800 scroll-reveal visible">
                    <?php echo $is_en ? 'Product Categories' : 'Danh mục sản phẩm'; ?>
                </h2>
                <div class="flex flex-wrap justify-center items-center gap-3 scroll-reveal delay-150 visible">
                    <a href="#instant-camera" class="nav-link px-4 py-2 rounded-full text-sm font-semibold text-neutral-600 bg-neutral-100 hover:bg-primary-50 hover:text-primary-600 transition-all duration-300"><?php echo $is_en ? 'Instant Cameras' : 'Máy ảnh tức thời'; ?></a>
                    <a href="#photo-printers" class="nav-link px-4 py-2 rounded-full text-sm font-semibold text-neutral-600 bg-neutral-100 hover:bg-primary-50 hover:text-primary-600 transition-all duration-300"><?php echo $is_en ? 'Photo Printers' : 'Máy in ảnh'; ?></a>
                    <a href="#document-printers" class="nav-link px-4 py-2 rounded-full text-sm font-semibold text-neutral-600 bg-neutral-100 hover:bg-primary-50 hover:text-primary-600 transition-all duration-300"><?php echo $is_en ? 'Portable Document Printers' : 'Máy in tài liệu di động'; ?></a>
                    <a href="#portable-label-printers" class="nav-link px-4 py-2 rounded-full text-sm font-semibold text-neutral-600 bg-neutral-100 hover:bg-primary-50 hover:text-primary-600 transition-all duration-300"><?php echo $is_en ? 'Label Makers' : 'Máy in nhãn cầm tay'; ?></a>
                    <a href="#commercial-3d-printers" class="nav-link px-4 py-2 rounded-full text-sm font-semibold text-neutral-600 bg-neutral-100 hover:bg-primary-50 hover:text-primary-600 transition-all duration-300"><?php echo $is_en ? '3D Printers' : 'Máy in 3D'; ?></a>
                    <a href="#logistics-label-printers" class="nav-link px-4 py-2 rounded-full text-sm font-semibold text-neutral-600 bg-neutral-100 hover:bg-primary-50 hover:text-primary-600 transition-all duration-300"><?php echo $is_en ? 'Shipping Label Printers' : 'Máy in nhãn vận chuyển'; ?></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Sections -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 py-16 space-y-24">

            <!-- 1. Instant Camera -->
            <section id="instant-camera" class="product-section" style="scroll-margin-top: 80px;">
                <div class="relative mb-12 scroll-reveal visible">
                    <img src="<?php echo esc_url($img_base . 'Color-Photo-Printers_1.png'); ?>" alt="Instant Cameras" class="w-full h-auto object-cover rounded-2xl shadow-lg">
                    <div class="absolute inset-0 rounded-2xl"></div>
                    <div class="absolute inset-0 flex flex-col justify-center text-right px-6 max-w-7xl">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight drop-shadow-lg">
                            <?php echo $is_en ? 'Instant Cameras' : 'Máy ảnh tức thời'; ?>
                        </h2>
                        <p class="mt-3 text-lg md:text-xl text-white">
                            <?php echo $is_en ? 'Enjoy the instant gratification of snapping and printing.' : 'Thưởng thức sự hài lòng ngay lập tức của việc chụp ảnh và in.'; ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-5 text-center">
                    <a href="<?php echo esc_url(hprt_product_url('instant-camera-z5s')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202506161624341148.png'); ?>" alt="Z5S" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">Z5S</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Bluetooth Instant Print Camera' : 'Máy ảnh tức thời Bluetooth'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('instant-print-camera-z3')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202411221759305480.png'); ?>" alt="Z3" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">Z3</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Instant Camera with Screen' : 'Máy ảnh tức thời với màn hình'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('instant-camera-z1')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202411221755397745.png'); ?>" alt="Z1" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">Z1</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Instant Camera Printer' : 'Máy in ảnh tức thời'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('vintage-instant-camera-z2')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202411221756419381.png'); ?>" alt="Z2" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">Z2</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Vintage Instant Print Camera' : 'Máy ảnh in tức thời Vintage'; ?></h3>
                        </div>
                    </a>
                </div>
            </section>

            <!-- 2. Photo Printers -->
            <section id="photo-printers" class="product-section" style="scroll-margin-top: 80px;">
                <div class="relative mb-12 scroll-reveal visible">
                    <img src="<?php echo esc_url($img_base . 'Photo-Printers_2.jpg'); ?>" alt="Photo Printers" class="w-full h-auto object-cover rounded-2xl shadow-lg">
                    <div class="absolute inset-0 bg-black/20 rounded-2xl"></div>
                    <div class="absolute inset-0 flex flex-col justify-center text-right px-6 max-w-7xl">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight drop-shadow-lg">
                            <?php echo $is_en ? 'Photo Printers' : 'Máy in ảnh'; ?>
                        </h2>
                        <p class="mt-3 text-lg md:text-xl text-white">
                            <?php echo $is_en ? 'Make memories real, from screen to hand in seconds' : 'Biến ký ức thành hiện thực, từ màn hình ra tay chỉ trong vài giây'; ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-5 text-center">
                    <a href="<?php echo esc_url(hprt_product_url('portable-photo-printer-mt53i')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202510171810105696.png'); ?>" alt="MT56i" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">MT56i</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Portable Photo Printer' : 'Máy in ảnh di động'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('mini-photo-printer')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Inkless Portable Printer.jpg'); ?>" alt="MT53" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">MT53</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mini Photo Printer' : 'Máy in ảnh mini'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('portable-instant-photo-printer-cp2100')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202411221754481539.png'); ?>" alt="CP2100" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">CP2100</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Portable Photo Printer' : 'Máy in ảnh di động'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('mobile-photo-printer-cp4100')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '20231226162084020.jpg'); ?>" alt="CP4100" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">CP4100</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? '4x6" Mobile Photo Printer' : 'Máy in ảnh di động 4x6"'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('home-photo-printer-cp6000')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202411221752577792.png'); ?>" alt="CP6000" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">CP6000</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Home Photo Printer' : 'Máy in ảnh gia đình'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('compact-photo-printer-cp4000')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'best mini photo printer.jpg'); ?>" alt="CP4000" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">CP4000</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Compact Photo Printer' : 'Máy in ảnh nhỏ gọn'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('hprt-compact-photo-printer-cp4000l')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Compact Photo Printer.jpg'); ?>" alt="CP4000L" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">CP4000L</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Desktop Photo Printer' : 'Máy in ảnh để bàn'; ?></h3>
                        </div>
                    </a>
                </div>
            </section>

            <!-- 3. Portable Document Printers -->
            <section id="document-printers" class="product-section" style="scroll-margin-top: 80px;">
                <div class="relative mb-12 scroll-reveal visible">
                    <img src="<?php echo esc_url($img_base . 'Portable-A4-Printers.png'); ?>" alt="Portable Document Printers" class="w-full h-auto object-cover rounded-2xl shadow-lg">
                    <div class="absolute inset-0 bg-black/20 rounded-2xl"></div>
                    <div class="absolute inset-0 flex flex-col justify-center px-6 max-w-4xl">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight drop-shadow-lg">
                            <?php echo $is_en ? 'Portable Document Printers' : 'Máy in tài liệu di động'; ?>
                        </h2>
                        <p class="mt-3 text-lg md:text-xl text-white">
                            <?php echo $is_en ? 'Print your document any time anywhere.' : 'In tài liệu của bạn mọi lúc mọi nơi.'; ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-5 text-center">
                    <a href="<?php echo esc_url(hprt_product_url('mini-a4-printer-mt610-mt610-pro')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202411051441033605.png'); ?>" alt="MT610 / MT610 Pro" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">MT610 / MT610 Pro</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mini A4 Printer' : 'Máy in nhỏ A4'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('mobile-printer-for-a4-paper-mt800')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'mini portable A4 printer HPRT MT800.jpg'); ?>" alt="MT800" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">MT800</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mobile Printer for A4 Paper' : 'Máy in di động khổ A4'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('hprt-a4-mobile-printer')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'A4-Thermal-Printer.png'); ?>" alt="MT810" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">MT810</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Portable Document Printer' : 'Máy in tài liệu di động'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('intelligent-a4-printer-ft800-ft880')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Intelligent-A4-Printer.png'); ?>" alt="FT800 / FT880" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">FT800 / FT880</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Intelligent A4 Printer' : 'Máy in thông minh A4'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('mobile-printer-for-a4-paper')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Portable-Printer-for-A4-paper.png'); ?>" alt="MT800Q" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">MT800Q</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mobile Printer for A4 Paper' : 'Máy in di động khổ A4'; ?></h3>
                        </div>
                    </a>
                </div>
            </section>

            <!-- 4. Label Makers -->
            <section id="portable-label-printers" class="product-section" style="scroll-margin-top: 80px;">
                <div class="relative mb-12 scroll-reveal visible">
                    <img src="<?php echo esc_url($img_base . 'Label-Makers_1.png'); ?>" alt="Label Makers" class="w-full h-auto object-cover rounded-2xl shadow-lg">
                    <div class="absolute inset-0 rounded-2xl"></div>
                    <div class="absolute inset-0 flex flex-col justify-center px-6 max-w-2xl">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight drop-shadow-lg">
                            <?php echo $is_en ? 'Label Makers' : 'Máy in nhãn cầm tay'; ?>
                        </h2>
                        <p class="mt-3 text-lg md:text-xl text-white">
                            <?php echo $is_en ? 'Portable label printing for easy organization, home, and creative DIY.' : 'In nhãn di động giúp sắp xếp gọn gàng cho gia đình và sáng tạo DIY.'; ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-5 text-center">
                    <a href="<?php echo esc_url(hprt_product_url('color-label-maker-zp100')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202510171607577042.png'); ?>" alt="ZP100" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">ZP100</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Color Label Maker' : 'Máy tạo nhãn màu'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('mini-label-printer')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'HPRT mini thermal label maker.png'); ?>" alt="H11" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">H11</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mini Label Printer' : 'Máy in nhãn mini'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('2-inch-thermal-label-printer-t20')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'T20 portable label printer.png'); ?>" alt="T20" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">T20</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? '2-inch Thermal Label Printer' : 'Máy in nhãn nhiệt 2 inch'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('mobile-label-printer-qutie')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Portable Label Printer.jpg'); ?>" alt="Qutie" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">Qutie</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mobile Label Printer' : 'Máy in nhãn di động'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('inkless-sticker-printer-new-1')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Inkless-Sticker-Printer.png'); ?>" alt="New 1" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">New 1</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Inkless Sticker Printer' : 'Máy in nhãn dán không mực'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('label-maker-m1')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Label-Maker.png'); ?>" alt="M1" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">M1</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Label Maker' : 'Máy tạo nhãn'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('mobile-thermal-label-printer-hm-t260-t360')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Mobile Label Printer.png'); ?>" alt="HM-T260 / T360" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">HM-T260 / T360</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mobile Thermal Label Printer' : 'Máy in nhãn nhiệt di động'; ?></h3>
                        </div>
                    </a>
                </div>
            </section>

            <!-- 5. 3D Printers -->
            <section id="commercial-3d-printers" class="product-section relative" style="scroll-margin-top: 80px;">
                <div class="relative mb-12 scroll-reveal visible">
                    <img src="<?php echo esc_url($img_base . '3D-Printers.png'); ?>" alt="3D Printers" class="w-full h-auto object-cover rounded-2xl shadow-lg">
                    <div class="absolute inset-0 bg-black/20 rounded-2xl"></div>
                    <div class="absolute inset-0 flex flex-col justify-center px-6 max-w-2xl">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight drop-shadow-lg">
                            <?php echo $is_en ? '3D Printers' : 'Máy in 3D'; ?>
                        </h2>
                        <p class="mt-3 text-lg md:text-xl text-gray-200">
                            <?php echo $is_en ? 'High-precision desktop 3D printers for creative designs.' : 'Máy in 3D để bàn chính xác cao cho thiết kế sáng tạo.'; ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-5 text-center">
                    <a href="<?php echo esc_url(hprt_product_url('fdm-3d-printer-f210')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'High-Precision-3D-Printer.png'); ?>" alt="FDM-F210" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">FDM-F210</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Desktop High Precision FDM Printer' : 'Máy in 3D FDM để bàn chính xác cao'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('consumer-grade-additive-manufacturing-equipment-fdm-f110')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . '202408201105562373.jpg'); ?>" alt="FDM-F110" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">FDM-F110</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Consumer-grade FDM 3D Printer' : 'Máy in 3D FDM tiêu dùng'; ?></h3>
                        </div>
                    </a>
                </div>
            </section>

            <!-- 6. Shipping Label Printers -->
            <section id="logistics-label-printers" class="product-section" style="scroll-margin-top: 80px;">
                <div class="relative mb-12 scroll-reveal visible">
                    <img src="<?php echo esc_url($img_base . 'Shipping-Label-Printers.png'); ?>" alt="Shipping Label Printers" class="w-full h-auto object-cover rounded-2xl shadow-lg">
                    <div class="absolute inset-0 bg-black/20 rounded-2xl"></div>
                    <div class="absolute inset-0 flex flex-col justify-center text-right px-6 max-w-7xl">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight drop-shadow-lg">
                            <?php echo $is_en ? 'Shipping Label Printers' : 'Máy in nhãn vận chuyển'; ?>
                        </h2>
                        <p class="mt-3 text-lg md:text-xl text-white">
                            <?php echo $is_en ? 'High-speed shipping label printers for e-commerce.' : 'Máy in nhãn vận chuyển tốc độ cao cho thương mại điện tử.'; ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-5 text-center">
                    <a href="<?php echo esc_url(hprt_product_url('mobile-receipt-printer-hm-a300e')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'bluetooth receipt printer.jpeg'); ?>" alt="HM-A300E" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">HM-A300E</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? 'Mobile Label Receipt Printer' : 'Máy in biên nhận nhãn di động'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('3-inch-mobile-thermal-label-printer-hm-t3-pro')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Small Mobile Printer.jpg'); ?>" alt="HM-T3 PRO" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">HM-T3 PRO</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? '3-inch Mobile Thermal Label Printer' : 'Máy in nhãn nhiệt di động 3 inch'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('4-inch-thermal-label-printer-sl43')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'label maker for shipping.png'); ?>" alt="SL43" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">SL43</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? '4-inch Thermal Label Printer' : 'Máy in nhãn nhiệt 4 inch'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('4-inch-direct-thermal-shipping-label-printer-sl41')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Direct Thermal Shipping Label Printer.jpeg'); ?>" alt="SL41" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">SL41</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? '4-inch Direct Thermal Shipping Label Printer' : 'Máy in nhãn vận chuyển nhiệt trực tiếp 4 inch'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('4-inch-direct-thermal-shipping-label-printer')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Supermarket Label Cloud Printer.jpg'); ?>" alt="SL42" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">SL42</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? '4-inch Direct Thermal Shipping Label Printer' : 'Máy in nhãn vận chuyển nhiệt trực tiếp 4 inch'; ?></h3>
                        </div>
                    </a>
                    <a href="<?php echo esc_url(hprt_product_url('3-inch-direct-thermal-label-printer-sl32')); ?>" class="group block hover:shadow-xl hover:rounded-xl transition-all duration-300 hover:-translate-y-1.5 overflow-hidden scroll-reveal visible">
                        <img class="w-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($img_base . 'Thermal Label Printer.jpg'); ?>" alt="SL32" loading="lazy">
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-neutral-800">SL32</h4>
                            <h3 class="text-xs text-neutral-500"><?php echo $is_en ? '3-inch Direct Thermal Label Printer' : 'Máy in nhãn nhiệt trực tiếp 3 inch'; ?></h3>
                        </div>
                    </a>
                </div>
            </section>
        </div>
    </div>

    <!-- Video Section -->
    <section class="py-16 md:py-24 bg-neutral-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div class="lg:text-left scroll-reveal visible">
                    <h2 class="text-4xl font-extrabold text-neutral-800 tracking-tight">
                        <?php echo $is_en ? 'Creativity in Motion' : 'Sáng tạo trong chuyển động'; ?>
                    </h2>
                    <p class="mt-4 text-lg text-neutral-600">
                        <?php echo $is_en
                            ? 'At HPRT Consumer Electronics Division, we are committed to making printing, documentation, and creative expression easier and more inspiring for people worldwide. From portable photo printers that capture memories instantly, to home and office solutions that boost productivity, we design every product with innovation, quality, and user experience at its core.'
                            : 'Tại Bộ phận Điện tử tiêu dùng HPRT, chúng tôi cam kết giúp việc in ấn, xử lý tài liệu và sáng tạo trở nên dễ dàng và đầy cảm hứng hơn cho mọi người trên toàn thế giới. Từ máy in ảnh di động lưu giữ kỷ niệm tức thì đến các giải pháp gia đình và văn phòng nâng cao hiệu suất, mọi sản phẩm đều lấy đổi mới, chất lượng và trải nghiệm người dùng làm cốt lõi.'; ?>
                    </p>
                    <a href="#inquiry-form" class="mt-8 inline-block bg-primary text-white font-bold py-3 px-8 rounded-lg shadow-md hover:bg-primary-600 transition-all duration-300 transform hover:text-white hover:-translate-y-1">
                        <?php echo $is_en ? 'Explore Our Story' : 'Khám phá câu chuyện của chúng tôi'; ?>
                    </a>
                </div>
                <div class="relative group cursor-pointer aspect-video rounded-2xl shadow-2xl overflow-hidden scroll-reveal delay-150 visible">
                    <iframe class="absolute inset-0 w-full h-full" src="https://www.youtube.com/embed/yAqTeQL6q-c" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Winning Awards Section -->
    <section id="winning-awards" class="py-16 md:py-24 bg-gradient-to-br">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12 scroll-reveal visible">
                <h2 class="text-4xl font-extrabold text-neutral-800 tracking-tight">
                    <?php echo $is_en ? 'Internationally Recognized Design' : 'Thiết kế được công nhận quốc tế'; ?>
                </h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 md:gap-8">
                <div class="p-4 bg-white/60 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 scroll-reveal visible">
                    <div class="flex flex-col items-center text-center h-full justify-center">
                        <div class="flex-shrink-0 flex justify-center items-center h-16 mb-3">
                            <img src="<?php echo esc_url($img_base . 'reddot-winner-2022.png'); ?>" alt="Red Dot Winner 2022" class="h-14 w-14 object-contain" loading="lazy">
                        </div>
                        <h3 class="text-sm font-semibold text-neutral-800 leading-tight"><?php echo $is_en ? 'reddot winner 2022' : 'reddot chiến thắng 2022'; ?></h3>
                    </div>
                </div>
                <div class="p-4 bg-white/60 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 scroll-reveal delay-75 visible">
                    <div class="flex flex-col items-center text-center h-full justify-center">
                        <div class="flex-shrink-0 flex justify-center items-center h-16 mb-3">
                            <img src="<?php echo esc_url($img_base . 'Contemporary-Good-Design.png'); ?>" alt="Contemporary Good Design" class="h-14 w-14 object-contain" loading="lazy">
                        </div>
                        <h3 class="text-sm font-semibold text-neutral-800 leading-tight"><?php echo $is_en ? 'Contemporary Good Design' : 'Thiết kế tốt đương đại'; ?></h3>
                    </div>
                </div>
                <div class="p-4 bg-white/60 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 scroll-reveal delay-150 visible">
                    <div class="flex flex-col items-center text-center h-full justify-center">
                        <div class="flex-shrink-0 flex justify-center items-center h-16 mb-3">
                            <img src="<?php echo esc_url($img_base . 'DIA-Award.png'); ?>" alt="DIA Award" class="h-14 w-14 object-contain" loading="lazy">
                        </div>
                        <h3 class="text-sm font-semibold text-neutral-800 leading-tight"><?php echo $is_en ? 'DIA Award' : 'Giải thưởng DIA'; ?></h3>
                    </div>
                </div>
                <div class="p-4 bg-white/60 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 scroll-reveal delay-200 visible">
                    <div class="flex flex-col items-center text-center h-full justify-center">
                        <div class="flex-shrink-0 flex justify-center items-center h-16 mb-3">
                            <img src="<?php echo esc_url($img_base . 'IDEA-Design-Award.png'); ?>" alt="IDEA Design Award" class="h-14 w-14 object-contain" loading="lazy">
                        </div>
                        <h3 class="text-sm font-semibold text-neutral-800 leading-tight"><?php echo $is_en ? 'IDEA Design Award' : 'Giải thưởng thiết kế IDEA'; ?></h3>
                    </div>
                </div>
                <div class="p-4 bg-white/60 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 scroll-reveal delay-300 visible">
                    <div class="flex flex-col items-center text-center h-full justify-center">
                        <div class="flex-shrink-0 flex justify-center items-center h-16 mb-3">
                            <img src="<?php echo esc_url($img_base . 'GOOD-DESIGN-AWARD-2022.png'); ?>" alt="GOOD DESIGN AWARD 2022" class="h-14 w-14 object-contain" loading="lazy">
                        </div>
                        <h3 class="text-sm font-semibold text-neutral-800 leading-tight"><?php echo $is_en ? 'GOOD DESIGN AWARD 2022' : 'Giải thưởng thiết kế tốt 2022'; ?></h3>
                    </div>
                </div>
                <div class="p-4 bg-white/60 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 scroll-reveal delay-500 visible">
                    <div class="flex flex-col items-center text-center h-full justify-center">
                        <div class="flex-shrink-0 flex justify-center items-center h-16 mb-3">
                            <img src="<?php echo esc_url($img_base . 'kapok.png'); ?>" alt="Kapok" class="h-14 w-14 object-contain" loading="lazy">
                        </div>
                        <h3 class="text-sm font-semibold text-neutral-800 leading-tight">Kapok</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News Section (Dynamic WP_Query) -->
    <?php
    $consumer_news = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'category_name'  => $is_en ? 'consumer-news-en' : 'dien-tu-tieu-dung',
        'lang'           => $is_en ? 'en' : 'vi',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    if ($consumer_news->have_posts()) :
    ?>
    <section class="bg-neutral-50 py-16 md:py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-12 text-center scroll-reveal visible">
                <h2 class="text-4xl font-extrabold tracking-tight text-neutral-800">
                    <?php echo $is_en ? 'Latest News & Insights' : 'Tin tức & Thông tin mới nhất'; ?>
                </h2>
                <p class="mx-auto mt-2 max-w-2xl text-lg text-neutral-500">
                    <?php echo $is_en
                        ? 'Stay updated with product announcements, tech tips, and stories from HPRT.'
                        : 'Hãy cập nhật các thông báo sản phẩm, mẹo công nghệ và câu chuyện từ HPRT.'; ?>
                </p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                <?php while ($consumer_news->have_posts()) : $consumer_news->the_post();
                    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                    if (!$thumb) {
                        $thumb = $img_base . 'MT53-mini-photo-printer-printing-high-quality-photos.png';
                    }
                    $excerpt = get_the_excerpt();
                    if (!$excerpt) {
                        $excerpt = wp_trim_words(wp_strip_all_tags(get_the_content()), 28);
                    }
                ?>
                <article class="group flex flex-col overflow-hidden rounded-xl bg-white shadow-md transition-all duration-300 hover:shadow-2xl scroll-reveal visible">
                    <a href="<?php echo esc_url(get_permalink()); ?>" class="block overflow-hidden">
                        <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="h-56 w-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                    </a>
                    <div class="flex flex-grow flex-col p-6">
                        <h3 class="mb-2 leading-tight text-neutral-800 line-clamp-2">
                            <a href="<?php echo esc_url(get_permalink()); ?>" class="transition-colors hover:text-primary text-xl font-bold">
                                <?php echo esc_html(get_the_title()); ?>
                            </a>
                        </h3>
                        <p class="flex-grow text-sm text-neutral-600 h-[63px] line-clamp-3">
                            <?php echo esc_html($excerpt); ?>
                        </p>
                        <a href="<?php echo esc_url(get_permalink()); ?>" class="mt-4 inline-flex items-center font-semibold text-primary group-hover:underline">
                            <?php echo $is_en ? 'Read More' : 'Đọc thêm'; ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="ml-1 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Dynamic Inquiry Form -->
    <section id="inquiry-form" class="hprt-consumer-inquiry">
        <div class="hprt-consumer-inquiry-card">
            <h2><?php echo $is_en ? 'Send an Inquiry Now' : 'Gửi yêu cầu ngay'; ?></h2>
            <p class="hprt-consumer-inquiry-sub"><?php echo $is_en
                ? 'Leave your project or product inquiry and our Vietnam team will respond promptly.'
                : 'Vui lòng để lại thông tin yêu cầu, đội ngũ HPRT Việt Nam sẽ liên hệ tư vấn sớm nhất.'; ?></p>

            <form class="hprt-ajax-quote-form" method="post">
                <input type="hidden" name="action" value="hprt_submit_quote">
                <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('hprt_vn_quote_nonce')); ?>">
                <input type="hidden" name="topic" value="<?php echo esc_attr($is_en ? 'Consumer Electronics Inquiry' : 'Yêu cầu tư vấn Điện tử tiêu dùng'); ?>">

                <div class="hprt-quote-grid">
                    <div class="hprt-quote-field">
                        <label for="consumer-fullname"><?php echo $is_en ? 'Full Name *' : 'Họ và tên *'; ?></label>
                        <input id="consumer-fullname" type="text" name="full_name" required placeholder="<?php echo esc_attr($is_en ? 'Enter your name' : 'Nhập họ và tên'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="consumer-phone"><?php echo $is_en ? 'Phone Number *' : 'Số điện thoại *'; ?></label>
                        <input id="consumer-phone" type="tel" name="phone" required placeholder="<?php echo esc_attr($is_en ? 'Enter phone number' : 'Nhập số điện thoại'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="consumer-email">Email *</label>
                        <input id="consumer-email" type="email" name="email" required placeholder="<?php echo esc_attr($is_en ? 'Enter email address' : 'Nhập địa chỉ email'); ?>">
                    </div>

                    <div class="hprt-quote-field">
                        <label for="consumer-company"><?php echo $is_en ? 'Company Name' : 'Tên công ty'; ?></label>
                        <input id="consumer-company" type="text" name="company" placeholder="<?php echo esc_attr($is_en ? 'Optional' : 'Không bắt buộc'); ?>">
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="consumer-branch"><?php echo $is_en ? 'Support Branch *' : 'Chi nhánh tiếp nhận *'; ?></label>
                        <select id="consumer-branch" name="branch" required>
                            <?php if (function_exists('hprt_vn_render_branch_options')) { hprt_vn_render_branch_options(true); } ?>
                        </select>
                    </div>

                    <div class="hprt-quote-field full">
                        <label for="consumer-message"><?php echo $is_en ? 'Message / Requirements *' : 'Nội dung yêu cầu *'; ?></label>
                        <textarea id="consumer-message" name="message" rows="4" required placeholder="<?php echo esc_attr($is_en ? 'Enter your requirements...' : 'Nhập nội dung yêu cầu của bạn...'); ?>"></textarea>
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

<?php get_footer(); ?>
