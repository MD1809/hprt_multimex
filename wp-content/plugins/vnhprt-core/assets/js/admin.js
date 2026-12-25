document.addEventListener('DOMContentLoaded', function () {
    var placeholders = {
        'tag-name': 'Ví dụ: Máy in hóa đơn POS',
        'tag-slug': 'Tự động tạo nếu để trống (vd: may-in-hoa-don)',
        'tag-description': 'Nhập mô tả ngắn hiển thị cho mục này...',
        'name': 'Ví dụ: Máy in hóa đơn POS',
        'slug': 'vd: may-in-hoa-don',
        'description': 'Nhập mô tả ngắn...',
        'tag-search-input': 'Tìm danh mục / ngành...',
        'post-search-input': 'Tìm kiếm theo tên, mã model...',
        'media-search-input': 'Tìm kiếm hình ảnh, tệp tin...',
        'user-search-input': 'Tìm kiếm thành viên...',
        'excerpt': 'Nhập mô tả tóm tắt ngắn gọn...',
        'post_name': 'Tự động tạo nếu để trống',
        'newcategory': 'Tên chuyên mục mới...',
        'newhprt_category': 'Tên danh mục mới...',
        'newhprt_industry': 'Tên ngành mới...',
        'new-tag-post_tag': 'Nhập thẻ mới, cách nhau dấu phẩy...',
        'user_login': 'Nhập tên đăng nhập...',
        'email': 'email@congty.vn',
        'first_name': 'Nhập họ...',
        'last_name': 'Nhập tên...',
        'url': 'https://...',
        'blogname': 'Ví dụ: HPRT Việt Nam',
        'blogdescription': 'Mô tả ngắn về website...'
    };

    Object.keys(placeholders).forEach(function (id) {
        var el = document.getElementById(id);
        if (el && !el.getAttribute('placeholder')) {
            el.setAttribute('placeholder', placeholders[id]);
        }
    });

    var isTaxModalPage = document.body.classList.contains('taxonomy-hprt_category') ||
                         document.body.classList.contains('taxonomy-hprt_industry');
    var colLeft = document.getElementById('col-left');
    var colWrap = colLeft ? colLeft.querySelector('.col-wrap') : null;
    var heading = document.querySelector('.wrap h1.wp-heading-inline');

    if (isTaxModalPage && colLeft && colWrap && heading) {
        var btnLabel = document.body.classList.contains('taxonomy-hprt_category')
            ? 'Thêm danh mục mới'
            : 'Thêm ngành mới';

        var addBtn = document.createElement('a');
        addBtn.href = '#';
        addBtn.className = 'page-title-action';
        addBtn.textContent = btnLabel;
        heading.insertAdjacentElement('afterend', addBtn);

        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'hprt-modal-close';
        closeBtn.setAttribute('aria-label', 'Đóng');
        closeBtn.innerHTML = '&times;';
        colWrap.appendChild(closeBtn);

        var openModal = function (e) {
            if (e) e.preventDefault();
            colLeft.classList.add('is-open');
            var nameInput = document.getElementById('tag-name');
            if (nameInput) setTimeout(function () { nameInput.focus(); }, 50);
        };

        var closeModal = function () {
            colLeft.classList.remove('is-open');
        };

        addBtn.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        colLeft.addEventListener('click', function (e) {
            if (e.target === colLeft) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && colLeft.classList.contains('is-open')) {
                closeModal();
            }
        });

        if (window.jQuery) {
            window.jQuery(document).on('ajaxSuccess', function (event, xhr, settings) {
                if (settings && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') !== -1) {
                    var err = document.querySelector('#ajax-response .error');
                    if (!err) {
                        setTimeout(closeModal, 250);
                    }
                }
            });
        }
    }

    var galInput = document.getElementById('hprt_gallery_ids');
    var galPreview = document.getElementById('hprt_gallery_preview');
    var pickBtn = document.querySelector('.hprt-btn-pick-gallery');

    function syncGalleryIds() {
        if (!galInput || !galPreview) return;
        var ids = [];
        galPreview.querySelectorAll('.hprt-gal-item').forEach(function (item) {
            if (item.dataset.id) ids.push(item.dataset.id);
        });
        galInput.value = ids.join(',');
    }

    if (pickBtn && window.wp && wp.media) {
        var mediaFrame = null;
        pickBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (!mediaFrame) {
                mediaFrame = wp.media({
                    title: 'Chọn ảnh thư viện sản phẩm',
                    button: { text: 'Thêm vào thư viện' },
                    multiple: true
                });
                mediaFrame.on('select', function () {
                    var selection = mediaFrame.state().get('selection');
                    selection.each(function (attachment) {
                        var att = attachment.toJSON();
                        if (!galPreview.querySelector('.hprt-gal-item[data-id="' + att.id + '"]')) {
                            var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
                            var div = document.createElement('div');
                            div.className = 'hprt-gal-item';
                            div.dataset.id = String(att.id);
                            div.innerHTML = '<img src="' + url + '" alt=""><button type="button" class="hprt-gal-remove" title="Xóa ảnh">&times;</button>';
                            galPreview.appendChild(div);
                        }
                    });
                    syncGalleryIds();
                });
            }
            mediaFrame.open();
        });
    }

    if (galPreview) {
        galPreview.addEventListener('click', function (e) {
            if (e.target.classList.contains('hprt-gal-remove')) {
                e.target.closest('.hprt-gal-item').remove();
                syncGalleryIds();
            }
        });
    }

    var addSpecBtn = document.querySelector('.hprt-btn-add-spec');
    var specsBody = document.querySelector('#hprt_specs_table tbody');
    if (addSpecBtn && specsBody) {
        addSpecBtn.addEventListener('click', function () {
            var tr = document.createElement('tr');
            tr.innerHTML = '<td><input type="text" name="hprt_spec_keys[]" placeholder="Tên thông số"></td>' +
                           '<td><input type="text" name="hprt_spec_vals[]" placeholder="Giá trị"></td>' +
                           '<td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>';
            specsBody.appendChild(tr);
            tr.querySelector('input').focus();
        });
    }

    var addDlBtn = document.querySelector('.hprt-btn-add-dl');
    var dlBody = document.querySelector('#hprt_downloads_table tbody');
    if (addDlBtn && dlBody) {
        addDlBtn.addEventListener('click', function () {
            var tr = document.createElement('tr');
            tr.innerHTML = '<td><input type="text" name="hprt_dl_names[]" placeholder="Tên tài liệu"></td>' +
                           '<td><select name="hprt_dl_types[]"><option value="Driver">Driver</option><option value="Manual">Hướng dẫn sử dụng</option><option value="SDK">SDK</option><option value="Software">Phần mềm</option></select></td>' +
                           '<td><input type="url" name="hprt_dl_urls[]" placeholder="https://..."></td>' +
                           '<td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>';
            dlBody.appendChild(tr);
            tr.querySelector('input').focus();
        });
    }

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('hprt-row-remove')) {
            var row = e.target.closest('tr');
            var tbody = row ? row.parentElement : null;
            if (tbody && tbody.children.length > 1) {
                row.remove();
            } else if (row) {
                row.querySelectorAll('input').forEach(function (inp) { inp.value = ''; });
            }
        }
    });

    var isCleanPostForm = document.body.classList.contains('post-type-hprt_product') ||
                          document.body.classList.contains('post-type-hprt_solution') ||
                          document.body.classList.contains('post-type-hprt_policy') ||
                          document.body.classList.contains('post-type-hprt_brand') ||
                          document.body.classList.contains('post-type-post') ||
                          document.body.classList.contains('post-type-hprt_inquiry');

    if (isCleanPostForm) {
        var backBar = document.querySelector('.hprt-back-bar');
        var pageHeading = document.querySelector('.wrap h1.wp-heading-inline');
        if (backBar && pageHeading) {
            pageHeading.insertAdjacentElement('beforebegin', backBar);
        }

        var pubBtn = document.getElementById('publish');
        if (pubBtn) {
            if (document.body.classList.contains('post-type-hprt_product')) pubBtn.value = 'Lưu sản phẩm';
            else if (document.body.classList.contains('post-type-hprt_solution')) pubBtn.value = 'Lưu giải pháp';
            else if (document.body.classList.contains('post-type-hprt_policy')) pubBtn.value = 'Lưu chính sách';
            else if (document.body.classList.contains('post-type-hprt_brand')) pubBtn.value = 'Lưu thương hiệu';
            else if (document.body.classList.contains('post-type-post')) pubBtn.value = 'Lưu tin tức';
            else if (document.body.classList.contains('post-type-hprt_inquiry')) pubBtn.value = 'Lưu yêu cầu';
        }

        var mediaBtn = document.getElementById('insert-media-button');
        if (mediaBtn) {
            var moveMediaBtn = function () {
                var toolbar = document.querySelector('#wp-content-editor-container .mce-toolbar.mce-first > .mce-container-body');
                if (toolbar && mediaBtn.parentElement !== toolbar) {
                    mediaBtn.classList.add('hprt-inline-media-btn');
                    toolbar.appendChild(mediaBtn);
                    return true;
                }
                return false;
            };
            if (!moveMediaBtn()) {
                var tries = 0;
                var timer = setInterval(function () {
                    tries++;
                    if (moveMediaBtn() || tries > 30) {
                        clearInterval(timer);
                    }
                }, 150);
            }
        }
    }

    if (document.body.classList.contains('post-type-hprt_product')) {
        var titleSlot = document.getElementById('hprt-title-slot');
        var titleDiv = document.getElementById('titlediv');
        if (titleSlot && titleDiv) {
            titleSlot.appendChild(titleDiv);
        }
        var slugSlot = document.getElementById('hprt-slug-slot');
        var slugDiv = document.getElementById('slugdiv');
        if (slugSlot && slugDiv) {
            slugSlot.appendChild(slugDiv);
        }
        var featSlot = document.getElementById('hprt-featured-img-slot');
        var postImageDiv = document.getElementById('postimagediv');
        if (featSlot && postImageDiv) {
            featSlot.appendChild(postImageDiv);
        }
        var postBodyContent = document.getElementById('post-body-content');
        if (postBodyContent && !postBodyContent.querySelector('.hprt-desc-title')) {
            var descTitle = document.createElement('h3');
            descTitle.className = 'hprt-section-title hprt-desc-title';
            descTitle.textContent = 'Mô tả chi tiết sản phẩm';
            postBodyContent.insertAdjacentElement('afterbegin', descTitle);
        }
    }

    var bannerPickBtns = document.querySelectorAll('.hprt-banner-pick');
    if (bannerPickBtns.length && window.wp && wp.media) {
        var setUploaderState = function (targetId, url) {
            var input = document.getElementById(targetId);
            var wrap = document.querySelector('.hprt-banner-uploader[data-uploader-id="' + targetId + '"]');
            if (!input || !wrap) return;
            input.value = url;
            var dropzone = wrap.querySelector('.hprt-banner-dropzone');
            var preview = wrap.querySelector('.hprt-banner-preview');
            var placeholder = wrap.querySelector('.hprt-banner-placeholder');
            var actions = wrap.querySelector('.hprt-banner-actions');
            if (url) {
                if (dropzone) dropzone.classList.add('has-image');
                if (preview) { preview.src = url; preview.style.display = 'block'; }
                if (placeholder) placeholder.style.display = 'none';
                if (actions) actions.style.display = 'flex';
            } else {
                if (dropzone) dropzone.classList.remove('has-image');
                if (preview) { preview.src = ''; preview.style.display = 'none'; }
                if (placeholder) placeholder.style.display = 'flex';
                if (actions) actions.style.display = 'none';
            }
        };

        bannerPickBtns.forEach(function (btn) {
            var openMedia = function (e) {
                e.preventDefault();
                var targetId = btn.dataset.target;
                if (!targetId) return;
                var frame = wp.media({
                    title: 'Tải lên hoặc chọn ảnh Banner',
                    button: { text: 'Sử dụng ảnh này' },
                    multiple: false
                });
                frame.on('select', function () {
                    var att = frame.state().get('selection').first().toJSON();
                    setUploaderState(targetId, att.url || '');
                });
                frame.open();
            };
            btn.addEventListener('click', openMedia);
            if (btn.classList.contains('hprt-banner-dropzone')) {
                btn.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') openMedia(e);
                });
            }
        });

        document.querySelectorAll('.hprt-banner-clear').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setUploaderState(btn.dataset.target, '');
            });
        });

        var addTagForm = document.getElementById('addtag');
        if (addTagForm) {
            addTagForm.addEventListener('submit', function () {
                setTimeout(function () {
                    addTagForm.querySelectorAll('.hprt-banner-uploader').forEach(function (wrap) {
                        setUploaderState(wrap.dataset.uploaderId, '');
                    });
                }, 400);
            });
        }
    }
});
