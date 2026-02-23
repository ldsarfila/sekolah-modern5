/**
 * Main JavaScript for Sekolah Pro Theme
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

(function($) {
    'use strict';

    // Document Ready
    $(document).ready(function() {
        
        // Initialize AOS Animation
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100,
                easing: 'ease-in-out',
            });
        }
        
        // Sticky Header
        const header = document.getElementById('mainHeader');
        if (header) {
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > 100) {
                    $(header).addClass('scrolled');
                } else {
                    $(header).removeClass('scrolled');
                }
            });
        }
        
        // Scroll to Top Button
        const scrollTopBtn = document.getElementById('scrollTop');
        if (scrollTopBtn) {
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > 500) {
                    $(scrollTopBtn).addClass('visible');
                } else {
                    $(scrollTopBtn).removeClass('visible');
                }
            });
            
            $(scrollTopBtn).on('click', function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 600);
            });
        }
        
        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 600);
            }
        });
        
        // Counter Animation
        $('.counter').each(function() {
            const $this = $(this);
            const target = parseInt($this.data('target'));
            
            $({ count: 0 }).animate({ count: target }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.count));
                },
                complete: function() {
                    $this.text(target);
                }
            });
        });
        
        // Form Validation
        $('form').on('submit', function(e) {
            let valid = true;
            const $form = $(this);
            
            $form.find('input[required], select[required], textarea[required]').each(function() {
                if (!$(this).val().trim()) {
                    valid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            if (!valid) {
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Form Belum Lengkap',
                        text: 'Mohon lengkapi semua field yang wajib diisi',
                    });
                } else {
                    alert('Mohon lengkapi semua field yang wajib diisi');
                }
            }
        });
        
        // Remove invalid class on input
        $('input, select, textarea').on('input change', function() {
            $(this).removeClass('is-invalid');
        });
        
        // Image Lazy Loading
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img.lazy').forEach(img => {
                imageObserver.observe(img);
            });
        }
        
        // Mobile Menu Toggle
        $('.navbar-toggler').on('click', function() {
            $('body').toggleClass('menu-open');
        });
        
        // Dropdown hover for desktop
        if ($(window).width() > 992) {
            $('.dropdown').hover(
                function() {
                    $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeIn(200);
                },
                function() {
                    $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeOut(200);
                }
            );
        }
        
        // Print Button
        $('.btn-print').on('click', function(e) {
            e.preventDefault();
            window.print();
        });
        
        // Copy to Clipboard
        $('.btn-copy').on('click', function(e) {
            e.preventDefault();
            const text = $(this).data('copy');
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(function() {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersalin!',
                            text: 'Teks berhasil disalin ke clipboard',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });
        
        // Search Toggle
        $('.search-toggle').on('click', function(e) {
            e.preventDefault();
            $('.search-form').toggleClass('active');
            if ($('.search-form').hasClass('active')) {
                $('.search-form input').focus();
            }
        });
        
        // Close search on click outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-wrapper').length) {
                $('.search-form').removeClass('active');
            }
        });
        
        // Tab Navigation
        $('.nav-tabs .nav-link').on('click', function(e) {
            e.preventDefault();
            $(this).tab('show');
        });
        
        // Accordion
        $('.accordion-toggle').on('click', function() {
            $(this).toggleClass('active');
            $(this).next('.accordion-content').slideToggle(300);
        });
        
        // Gallery Lightbox
        $('.galeri-item').on('click', function() {
            const imgSrc = $(this).find('img').attr('src');
            const imgAlt = $(this).find('img').attr('alt');
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    imageUrl: imgSrc,
                    imageAlt: imgAlt,
                    showConfirmButton: false,
                    showCloseButton: true,
                    width: '90%',
                    padding: 0,
                    background: 'transparent',
                });
            }
        });
        
        // Video Popup
        $('.video-popup').on('click', function(e) {
            e.preventDefault();
            const videoUrl = $(this).data('video');
            
            if (typeof Swal !== 'undefined' && videoUrl) {
                Swal.fire({
                    html: `<iframe width="100%" height="400" src="${videoUrl}" frameborder="0" allowfullscreen></iframe>`,
                    showConfirmButton: false,
                    showCloseButton: true,
                    width: '80%',
                });
            }
        });
        
        // Load More Button
        $('.load-more').on('click', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const page = parseInt($btn.data('page')) || 2;
            const postType = $btn.data('post-type') || 'post';
            
            $btn.prop('disabled', true).text('Loading...');
            
            $.ajax({
                url: sekolah_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'sekolah_load_more_posts',
                    page: page,
                    post_type: postType,
                    nonce: sekolah_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('.posts-container').append(response.data.html);
                        $btn.data('page', page + 1);
                        
                        if (!response.data.has_more) {
                            $btn.remove();
                        } else {
                            $btn.prop('disabled', false).text('Load More');
                        }
                        
                        // Reinitialize AOS for new elements
                        if (typeof AOS !== 'undefined') {
                            AOS.refresh();
                        }
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text('Load More');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Gagal memuat data. Silakan coba lagi.',
                        });
                    }
                }
            });
        });
        
        // Date Picker Initialization
        if ($.fn.datepicker) {
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true,
                language: 'id'
            });
        }
        
        // Time Picker
        if ($.fn.timepicker) {
            $('.timepicker').timepicker({
                showMeridian: false,
                defaultTime: false
            });
        }
        
        // Select2
        if ($.fn.select2) {
            $('.select2').select2({
                placeholder: 'Pilih...',
                allowClear: true,
                language: 'id'
            });
        }
        
        // DataTables
        if ($.fn.DataTable) {
            $('.datatable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
                },
                responsive: true,
                pageLength: 25
            });
        }
        
        // File Input Preview
        $('input[type="file"]').on('change', function() {
            const file = this.files[0];
            const $preview = $(this).closest('.form-group').find('.file-preview');
            
            if (file && $preview.length) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $preview.html(`<img src="${e.target.result}" class="img-thumbnail" style="max-height: 150px;">`);
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Confirm Delete
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Data yang dihapus tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    window.location.href = href;
                }
            }
        });
        
        // Tooltip Initialization
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
        
        // Popover Initialization
        if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        }
        
        // Toast Notification
        window.showToast = function(message, type = 'success') {
            if (typeof Swal !== 'undefined') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });
                
                Toast.fire({
                    icon: type,
                    title: message
                });
            } else {
                alert(message);
            }
        };
        
    });

    // Window Load
    $(window).on('load', function() {
        // Preloader
        $('.preloader').fadeOut(500);
        
        // Refresh AOS
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
    });

    // Window Resize
    $(window).on('resize', function() {
        // Refresh AOS on resize
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
    });

})(jQuery);
