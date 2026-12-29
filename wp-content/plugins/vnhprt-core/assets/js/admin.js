document.addEventListener('DOMContentLoaded', function () {
    var adminMenuToggle = document.getElementById('hprt-admin-menu-toggle');
    var adminMenuBackdrop = document.getElementById('hprt-admin-menu-backdrop');
    if (adminMenuToggle) {
        var setAdminMenuOpen = function (open) {
            document.body.classList.toggle('hprt-admin-menu-open', open);
            adminMenuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        adminMenuToggle.addEventListener('click', function () {
            setAdminMenuOpen(!document.body.classList.contains('hprt-admin-menu-open'));
        });
        if (adminMenuBackdrop) {
            adminMenuBackdrop.addEventListener('click', function () {
                setAdminMenuOpen(false);
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.body.classList.contains('hprt-admin-menu-open')) {
                setAdminMenuOpen(false);
            }
        });
        var adminMenu = document.getElementById('adminmenu');
        if (adminMenu) {
            adminMenu.addEventListener('click', function (e) {
                var link = e.target.closest('a.menu-top, .hprt-brand-link');
                if (!link || !link.getAttribute('href') || link.getAttribute('href') === '#') return;
                if (window.innerWidth <= 960) {
                    e.preventDefault();
                    e.stopPropagation();
                    setAdminMenuOpen(false);
                    window.location.href = link.href;
                }
            }, true);
        }
    }

    var placeholders = {
        'tag-name': 'Ví dụ: Máy in hóa đơn POS',
        'tag-slug': 'Tự động tạo nếu để trống (vd: may-in-hoa-don)',
        'tag-description': 'Nhập mô tả ngắn hiển thị cho mục này...',
        'name': 'Ví dụ: Máy in hóa đơn POS',
        'slug': 'vd: may-in-hoa-don',
        'description': 'Nhập mô tả ngắn...',
        'tag-search-input': document.body.classList.contains('taxonomy-hprt_industry') ? 'Tìm theo tên ngành...' : 'Tìm danh mục...',
        'post-search-input': document.body.classList.contains('post-type-hprt_brand')
            ? 'Tìm theo tên thương hiệu...'
            : (document.body.classList.contains('post-type-hprt_solution')
                ? 'Tìm theo tên giải pháp...'
                : (document.body.classList.contains('post-type-hprt_policy')
                    ? 'Tìm theo tên chính sách...'
                    : (document.body.classList.contains('post-type-hprt_inquiry')
                        ? 'Tìm theo tên, SĐT, email...'
                        : (document.body.classList.contains('post-type-post')
                            ? 'Tìm theo tiêu đề tin tức...'
                            : 'Tìm kiếm theo tên, mã model...')))),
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
        'pass1': 'Nhập mật khẩu...',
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
                if (!colLeft.classList.contains('is-open')) return;
                var isAddTag = false;
                if (settings && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') !== -1) {
                    isAddTag = true;
                } else if (settings && window.FormData && settings.data instanceof FormData && settings.data.get('action') === 'add-tag') {
                    isAddTag = true;
                } else if (xhr && typeof xhr.responseText === 'string' && xhr.responseText.indexOf('<wp_ajax>') !== -1 && xhr.responseText.indexOf('<term') !== -1) {
                    isAddTag = true;
                }
                if (isAddTag) {
                    var hasRespError = xhr && typeof xhr.responseText === 'string' && xhr.responseText.indexOf('<wp_error') !== -1;
                    setTimeout(function () {
                        var err = document.querySelector('#ajax-response .error');
                        if (!hasRespError && !err) {
                            closeModal();
                        }
                    }, 250);
                }
            });
        }
    }

    if (document.body.classList.contains('edit-php')) {
        var bannerHref = '';
        if (document.body.classList.contains('post-type-hprt_brand')) {
            bannerHref = 'edit.php?post_type=hprt_brand&page=hprt-banner-brands';
        }
        var titleAction = document.querySelector('.wrap .page-title-action');
        if (bannerHref && titleAction) {
            var bannerBtn = document.createElement('a');
            bannerBtn.href = bannerHref;
            bannerBtn.className = 'page-title-action';
            bannerBtn.textContent = 'Cấu hình Banner';
            titleAction.insertAdjacentElement('afterend', bannerBtn);
        }
    }

    if (document.body.classList.contains('post-type-hprt_product') ||
        document.body.classList.contains('post-type-hprt_brand') ||
        document.body.classList.contains('post-type-hprt_solution')) {
        var isBrandPost = document.body.classList.contains('post-type-hprt_brand');
        var isSolPost = document.body.classList.contains('post-type-hprt_solution');
        var prodForm = document.getElementById('post');
        var prodTitle = document.getElementById('title');
        if (prodForm && prodTitle) {
            var emptyTitleMsg = isBrandPost
                ? 'Vui lòng nhập Tên thương hiệu.'
                : (isSolPost ? 'Vui lòng nhập Tên giải pháp.' : 'Vui lòng nhập Tên sản phẩm.');
            prodTitle.required = true;
            prodTitle.addEventListener('input', function () {
                prodTitle.setCustomValidity('');
            });
            prodForm.addEventListener('submit', function (e) {
                if (prodTitle.value.trim() === '') {
                    e.preventDefault();
                    prodTitle.setCustomValidity(emptyTitleMsg);
                    prodTitle.reportValidity();
                    prodTitle.focus();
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
            var lastGroup = '';
            var groupInputs = specsBody.querySelectorAll('input[name="hprt_spec_groups[]"]');
            if (groupInputs.length) {
                lastGroup = groupInputs[groupInputs.length - 1].value || '';
            }
            var tr = document.createElement('tr');
            tr.innerHTML = '<td><input type="text" name="hprt_spec_groups[]" placeholder="Nhóm (vd: In ấn)"></td>' +
                           '<td><input type="text" name="hprt_spec_keys[]" placeholder="Tên thông số"></td>' +
                           '<td><input type="text" name="hprt_spec_vals[]" placeholder="Giá trị"></td>' +
                           '<td><button type="button" class="hprt-row-remove" title="Xóa dòng">&times;</button></td>';
            var newGroupInp = tr.querySelector('input[name="hprt_spec_groups[]"]');
            if (newGroupInp && lastGroup) {
                newGroupInp.value = lastGroup;
            }
            specsBody.appendChild(tr);
            var keyInp = tr.querySelector('input[name="hprt_spec_keys[]"]');
            if (keyInp) keyInp.focus();
        });
    }

    var addDlBtn = document.querySelector('.hprt-btn-add-dl');
    var dlBody = document.querySelector('#hprt_downloads_table tbody');
    if (addDlBtn && dlBody) {
        addDlBtn.addEventListener('click', function () {
            var tr = document.createElement('tr');
            tr.innerHTML = '<td><input type="text" name="hprt_dl_names[]" placeholder="Tên tài liệu (tùy chọn)"></td>' +
                           '<td><select name="hprt_dl_types[]">' +
                           '<option value="Drivers">Drivers</option>' +
                           '<option value="Driver">Driver</option>' +
                           '<option value="Manual">Manual (Hướng dẫn)</option>' +
                           '<option value="Label Editor">Label Editor</option>' +
                           '<option value="SDK">SDK</option>' +
                           '<option value="Leaflet">Leaflet (Brochure)</option>' +
                           '<option value="Utility">Utility (Tiện ích)</option>' +
                           '<option value="Software">Software (Phần mềm)</option>' +
                           '</select></td>' +
                           '<td><select name="hprt_dl_os[]">' +
                           '<option value="-">— (Không rõ)</option>' +
                           '<option value="Windows">Windows</option>' +
                           '<option value="Mac">Mac</option>' +
                           '<option value="Linux">Linux</option>' +
                           '<option value="Android">Android</option>' +
                           '<option value="iOS">iOS</option>' +
                           '</select></td>' +
                           '<td><input type="text" name="hprt_dl_versions[]" placeholder="vd: V1.0"></td>' +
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

    if (document.body.classList.contains('user-new-php') ||
        document.body.classList.contains('user-edit-php') ||
        document.body.classList.contains('profile-php')) {
        var userBackBar = document.querySelector('.hprt-back-bar');
        var userHeading = document.querySelector('.wrap h1');
        if (userBackBar && userHeading) {
            userHeading.insertAdjacentElement('beforebegin', userBackBar);
        }
        var profileForm = document.getElementById('your-profile');
        if (profileForm) {
            profileForm.querySelectorAll(':scope > h2').forEach(function (h2) {
                var next = h2.nextElementSibling;
                if (next && next.tagName === 'TABLE' && next.classList.contains('form-table')) {
                    var card = document.createElement('div');
                    card.className = 'hprt-user-card';
                    var isPersonalOrAbout = next.classList.contains('user-rich-editing-wrap') ||
                        !!next.querySelector('.user-rich-editing-wrap, .user-syntax-highlighting-wrap, .user-description-wrap, .user-profile-picture');
                    if (isPersonalOrAbout) {
                        card.classList.add('is-hidden-section');
                    }
                    h2.parentNode.insertBefore(card, h2);
                    card.appendChild(h2);
                    card.appendChild(next);
                }
            });
        }
    }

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
        var slugSlot = document.getElementById('hprt-slug-slot');
        var slugDiv = document.getElementById('slugdiv');
        if (slugSlot && slugDiv) {
            slugSlot.appendChild(slugDiv);
        }
        var postBodyContent = document.getElementById('post-body-content');
        if (postBodyContent && !postBodyContent.querySelector('.hprt-desc-title')) {
            var descTitle = document.createElement('h3');
            descTitle.className = 'hprt-section-title hprt-desc-title';
            descTitle.textContent = 'Mô tả chi tiết sản phẩm';
            postBodyContent.insertAdjacentElement('afterbegin', descTitle);
        }
    }

    if (document.body.classList.contains('post-type-hprt_brand')) {
        var brandBodyContent = document.getElementById('post-body-content');
        var brandTitleDiv = document.getElementById('titlediv');
        var brandRichDiv = document.getElementById('postdivrich');
        var brandBox2 = document.getElementById('postbox-container-2');
        var brandImgDiv = document.getElementById('postimagediv');

        if (brandBodyContent && brandTitleDiv && brandImgDiv) {
            var brandFeatSlot = document.createElement('div');
            brandFeatSlot.id = 'hprt-featured-img-slot';
            brandFeatSlot.className = 'hprt-mb-field';
            brandFeatSlot.style.marginTop = '16px';
            brandFeatSlot.innerHTML = '<label>Ảnh banner thương hiệu (Ảnh đại diện)</label>';
            brandTitleDiv.insertAdjacentElement('afterend', brandFeatSlot);
            brandFeatSlot.appendChild(brandImgDiv);
        }
        if (brandBox2 && brandRichDiv) {
            var brandContentWrap = document.createElement('div');
            brandContentWrap.className = 'postbox';
            brandContentWrap.style.padding = '18px 24px';
            brandContentWrap.innerHTML = '<h3 class="hprt-section-title" style="margin-bottom:12px;">Mô tả chi tiết thương hiệu</h3>';
            brandContentWrap.appendChild(brandRichDiv);
            brandBox2.appendChild(brandContentWrap);
        }
    }

    if (document.body.classList.contains('post-type-hprt_solution')) {
        var solBodyContent = document.getElementById('post-body-content');
        var solTitleDiv = document.getElementById('titlediv');
        var solRichDiv = document.getElementById('postdivrich');
        var solImgDiv = document.getElementById('postimagediv');
        if (solBodyContent && solTitleDiv && solImgDiv) {
            var solFeatSlot = document.createElement('div');
            solFeatSlot.id = 'hprt-featured-img-slot';
            solFeatSlot.className = 'hprt-mb-field';
            solFeatSlot.style.margin = '16px 0 20px';
            solFeatSlot.innerHTML = '<label>Ảnh banner giải pháp</label>';
            solTitleDiv.insertAdjacentElement('afterend', solFeatSlot);
            solFeatSlot.appendChild(solImgDiv);
        }
        if (solRichDiv && !solRichDiv.previousElementSibling?.classList?.contains('hprt-sol-desc-label')) {
            var solDescLabel = document.createElement('label');
            solDescLabel.className = 'hprt-sol-desc-label';
            solDescLabel.style.cssText = 'display:block;font-weight:600;margin-bottom:8px;';
            solDescLabel.textContent = 'Mô tả giải pháp';
            solRichDiv.insertAdjacentElement('beforebegin', solDescLabel);
        }
    }

    if (document.body.classList.contains('post-type-post')) {
        var postTitleDiv = document.getElementById('titlediv');
        var postRichDiv = document.getElementById('postdivrich');
        var postImgDiv = document.getElementById('postimagediv');
        var postCatDiv = document.getElementById('categorydiv');

        if (postTitleDiv && postImgDiv) {
            var postFeatSlot = document.createElement('div');
            postFeatSlot.id = 'hprt-featured-img-slot';
            postFeatSlot.className = 'hprt-mb-field';
            postFeatSlot.style.margin = '16px 0 20px';
            postFeatSlot.innerHTML = '<label>Ảnh đại diện bài viết</label>';
            postTitleDiv.insertAdjacentElement('afterend', postFeatSlot);
            postFeatSlot.appendChild(postImgDiv);
        }
        if (postCatDiv) {
            var anchor = document.getElementById('hprt-featured-img-slot') || postTitleDiv;
            if (anchor) {
                var postCatSlot = document.createElement('div');
                postCatSlot.id = 'hprt-post-cat-slot';
                postCatSlot.className = 'hprt-mb-field';
                postCatSlot.style.margin = '0 0 20px';
                postCatSlot.innerHTML = '<label>Chuyên mục bài viết</label>';
                anchor.insertAdjacentElement('afterend', postCatSlot);
                postCatSlot.appendChild(postCatDiv);
            }
        }
        if (postRichDiv && !postRichDiv.previousElementSibling?.classList?.contains('hprt-sol-desc-label')) {
            var postDescLabel = document.createElement('label');
            postDescLabel.className = 'hprt-sol-desc-label';
            postDescLabel.style.cssText = 'display:block;font-weight:600;margin-bottom:8px;';
            postDescLabel.textContent = 'Nội dung bài viết';
            postRichDiv.insertAdjacentElement('beforebegin', postDescLabel);
        }
    }

    var titleSlot = document.getElementById('hprt-title-slot');
    var titleDiv = document.getElementById('titlediv');
    if (titleSlot && titleDiv) {
        titleSlot.appendChild(titleDiv);
    }
    var featSlot = document.getElementById('hprt-featured-img-slot');
    var postImageDiv = document.getElementById('postimagediv');
    if (featSlot && postImageDiv) {
        featSlot.appendChild(postImageDiv);
    }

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

    var bannerPickBtns = document.querySelectorAll('.hprt-banner-pick');
    if (bannerPickBtns.length && window.wp && wp.media) {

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

    var syncActionColumns = function () {
        document.querySelectorAll('table.wp-list-table').forEach(function (table) {
            var tbody = table.querySelector('tbody');
            if (!tbody || !tbody.querySelector('.row-actions')) return;

            ['thead', 'tfoot'].forEach(function (secName) {
                var headerRow = table.querySelector(secName + ' > tr');
                if (headerRow && !headerRow.querySelector('.column-hprt_actions')) {
                    var th = document.createElement('th');
                    th.scope = 'col';
                    th.className = 'manage-column column-hprt_actions';
                    th.textContent = 'Thao tác';
                    headerRow.appendChild(th);
                }
            });

            tbody.querySelectorAll(':scope > tr').forEach(function (row) {
                if (row.classList.contains('inline-edit-row')) return;
                if (row.classList.contains('no-items')) {
                    var emptyTd = row.querySelector('td.colspanchange');
                    if (emptyTd && !emptyTd.dataset.hprtColspanDone) {
                        emptyTd.colSpan = (emptyTd.colSpan || 1) + 1;
                        emptyTd.dataset.hprtColspanDone = '1';
                    }
                    return;
                }
                var actionCell = row.querySelector(':scope > td.column-hprt_actions');
                if (!actionCell) {
                    actionCell = document.createElement('td');
                    actionCell.className = 'hprt_actions column-hprt_actions';
                    actionCell.dataset.colname = 'Thao tác';
                    row.appendChild(actionCell);
                }
                var rowActions = row.querySelector('.row-actions');
                if (rowActions && rowActions.parentElement !== actionCell) {
                    actionCell.appendChild(rowActions);
                }
            });
        });
    };

    syncActionColumns();
    var theList = document.getElementById('the-list');
    if (theList && window.MutationObserver) {
        var listObserver = new MutationObserver(function () {
            syncActionColumns();
        });
        listObserver.observe(theList, { childList: true });
    }

    var taxViews = document.querySelector('.hprt-tax-views');
    var taxFilter = document.querySelector('#col-right #posts-filter');
    if (taxViews && taxFilter) {
        taxFilter.insertAdjacentElement('beforebegin', taxViews);
    }

    var editTermModal = document.getElementById('hprt-edit-term-modal');
    var editTermForm = document.getElementById('hprt-edit-term-form');
    if (editTermModal && editTermForm) {
        var editTermMsg = document.getElementById('hprt-edit-term-msg');
        var editTermSave = document.getElementById('hprt-edit-term-save');
        var closeEditModal = function () {
            editTermModal.classList.remove('is-open');
            editTermModal.setAttribute('aria-hidden', 'true');
            if (editTermMsg) editTermMsg.textContent = '';
        };

        document.getElementById('hprt-edit-term-close').addEventListener('click', closeEditModal);
        document.getElementById('hprt-edit-term-cancel').addEventListener('click', closeEditModal);
        editTermModal.addEventListener('click', function (e) {
            if (e.target === editTermModal) closeEditModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && editTermModal.classList.contains('is-open')) {
                closeEditModal();
            }
        });

        document.addEventListener('click', function (e) {
            var link = e.target.closest('#the-list .row-actions .edit a, #the-list a.row-title');
            if (!link) return;
            e.preventDefault();

            var termId = new URL(link.href, window.location.origin).searchParams.get('tag_ID');
            if (!termId) return;

            editTermModal.classList.add('is-open');
            editTermModal.setAttribute('aria-hidden', 'false');
            if (editTermMsg) {
                editTermMsg.textContent = 'Đang tải dữ liệu...';
                editTermMsg.className = 'hprt-edit-term-msg';
            }
            if (editTermSave) editTermSave.disabled = true;

            var qs = new URLSearchParams({
                action: 'hprt_get_term',
                nonce: editTermForm.dataset.nonce,
                taxonomy: editTermForm.dataset.taxonomy,
                term_id: termId
            });

            fetch(editTermForm.dataset.ajaxUrl + '?' + qs.toString(), { credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res || !res.success || !res.data) {
                        throw new Error((res && res.data && res.data.message) || 'Không tải được dữ liệu.');
                    }
                    var d = res.data;
                    document.getElementById('hprt-edit-term-id').value = d.term_id;
                    document.getElementById('hprt-edit-term-name').value = d.name || '';
                    document.getElementById('hprt-edit-term-slug').value = d.slug || '';
                    document.getElementById('hprt-edit-term-desc').value = d.description || '';
                    var parentSel = document.getElementById('hprt-edit-term-parent');
                    if (parentSel) {
                        Array.from(parentSel.options).forEach(function (opt) {
                            opt.disabled = (String(opt.value) === String(d.term_id));
                        });
                        parentSel.value = String(d.parent || 0);
                    }
                    setUploaderState('hprt_edit_cat_banner_image', d.banner_image || '');
                    if (editTermMsg) editTermMsg.textContent = '';
                    if (editTermSave) editTermSave.disabled = false;
                })
                .catch(function (err) {
                    if (editTermMsg) {
                        editTermMsg.textContent = err.message || 'Có lỗi xảy ra.';
                        editTermMsg.className = 'hprt-edit-term-msg is-error';
                    }
                });
        });

        editTermForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (editTermSave) editTermSave.disabled = true;
            if (editTermMsg) {
                editTermMsg.textContent = 'Đang lưu...';
                editTermMsg.className = 'hprt-edit-term-msg';
            }

            var fd = new FormData(editTermForm);
            fd.append('action', 'hprt_update_term');
            fd.append('nonce', editTermForm.dataset.nonce);
            fd.append('taxonomy', editTermForm.dataset.taxonomy);

            fetch(editTermForm.dataset.ajaxUrl, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res || !res.success) {
                        throw new Error((res && res.data && res.data.message) || 'Lưu thất bại.');
                    }
                    window.location.reload();
                })
                .catch(function (err) {
                    if (editTermSave) editTermSave.disabled = false;
                    if (editTermMsg) {
                        editTermMsg.textContent = err.message || 'Có lỗi xảy ra.';
                        editTermMsg.className = 'hprt-edit-term-msg is-error';
                    }
                });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var adminMenu = document.getElementById('adminmenu');
    if (!adminMenu) return;
    var i18n = window.hprtAdminI18n || {};
    var groups = [
        { selector: '#menu-posts-hprt_product', label: i18n.grpProducts || 'Sản phẩm & Giải pháp' },
        { selector: '#menu-posts', label: i18n.grpContent || 'Nội dung & Hỗ trợ' },
        { selector: '#menu-posts-hprt_inquiry', label: i18n.grpSystem || 'Khách hàng & Hệ thống' }
    ];
    groups.forEach(function (g) {
        var el = adminMenu.querySelector(g.selector);
        if (el && !el.previousElementSibling?.classList?.contains('hprt-menu-group-label')) {
            var li = document.createElement('li');
            li.className = 'hprt-menu-group-label';
            li.textContent = g.label;
            el.insertAdjacentElement('beforebegin', li);
        }
    });
    var logoutEl = adminMenu.querySelector('#toplevel_page_hprt-logout');
    if (logoutEl && !logoutEl.previousElementSibling?.classList?.contains('hprt-menu-group-divider')) {
        var div = document.createElement('li');
        div.className = 'hprt-menu-group-divider';
        logoutEl.insertAdjacentElement('beforebegin', div);
    }
});
