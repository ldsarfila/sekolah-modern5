/**
 * Portal Guru & Siswa Scripts
 * Menangani interaksi tombol dan sidebar portal
 * 
 * @package Sekolah_Pro
 * @version 1.0.0
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // ================================================
        // SIDEBAR TOGGLE (MOBILE)
        // ================================================
        
        // Toggle sidebar on mobile
        $(document).on('click', '.navbar-toggler, [data-bs-toggle="collapse"]', function() {
            const sidebarId = $(this).attr('data-bs-target') || $(this).attr('href');
            if (sidebarId) {
                $(sidebarId).toggleClass('show');
            }
        });
        
        // Close sidebar when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.portal-sidebar, .navbar-toggler, [data-bs-toggle="collapse"]').length) {
                if (window.innerWidth < 768) {
                    $('.portal-sidebar').removeClass('show');
                }
            }
        });

        // ================================================
        // ACTIVE LINK HIGHLIGHTING
        // ================================================
        
        const currentPage = window.location.pathname;
        $('.portal-sidebar .nav-link').each(function() {
            const link = $(this).attr('href');
            if (link && currentPage.includes(link.split('/').pop())) {
                $(this).addClass('active').parent().siblings().find('.nav-link').removeClass('active');
            }
        });

        // ================================================
        // BUTTON EVENT HANDLERS
        // ================================================
        
        // Input Remedial Button
        $(document).on('click', '.btn-remedial, [data-action="remedial"]', function(e) {
            e.preventDefault();
            const studentId = $(this).data('student-id');
            const studentName = $(this).data('student-name');
            
            if (studentId) {
                showRemedialModal(studentId, studentName);
            }
        });
        
        // Export Button
        $(document).on('click', '.btn-export, [data-action="export"]', function(e) {
            e.preventDefault();
            const format = $(this).data('format') || 'excel';
            exportData(format);
        });
        
        // Print Button
        $(document).on('click', '.btn-print, [data-action="print"]', function(e) {
            e.preventDefault();
            window.print();
        });
        
        // Refresh/Reload Button
        $(document).on('click', '.btn-refresh, [data-action="refresh"]', function(e) {
            e.preventDefault();
            location.reload();
        });
        
        // Delete Button with confirmation
        $(document).on('click', '.btn-delete, [data-action="delete"]', function(e) {
            e.preventDefault();
            if (confirm('Apakah Anda yakin akan menghapus data ini?')) {
                const url = $(this).attr('href') || $(this).data('url');
                if (url) {
                    window.location.href = url;
                }
            }
        });

        // ================================================
        // MODAL FUNCTIONS
        // ================================================
        
        // Show Remedial Modal
        function showRemedialModal(studentId, studentName) {
            const modal = $(`
                <div class="modal fade" id="remedialModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Input Remidial</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Siswa:</strong> ${studentName}</p>
                                <form id="remedialForm">
                                    <div class="mb-3">
                                        <label for="remedialValue" class="form-label">Nilai Remidial</label>
                                        <input type="number" class="form-control" id="remedialValue" name="nilai_remedial" min="0" max="100" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="remedialNote" class="form-label">Catatan</label>
                                        <textarea class="form-control" id="remedialNote" name="catatan" rows="3"></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-primary" onclick="submitRemedial(${studentId})">Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            `);
            
            // Remove existing modal if any
            $('#remedialModal').remove();
            
            // Add and show modal
            $('body').append(modal);
            const bsModal = new bootstrap.Modal(document.getElementById('remedialModal'));
            bsModal.show();
        }

        // Submit Remedial Form
        window.submitRemedial = function(studentId) {
            const nilai = $('#remedialValue').val();
            const catatan = $('#remedialNote').val();
            
            if (!nilai) {
                alert('Silakan isi nilai remidial');
                return;
            }
            
            // Get AJAX URL from localized script or fallback
            const ajaxUrl = typeof sekolah_ajax !== 'undefined' ? sekolah_ajax.ajax_url : '/wp-admin/admin-ajax.php';
            const nonce = typeof sekolah_ajax !== 'undefined' ? sekolah_ajax.nonce : $('input[name="_wpnonce"]').val();
            
            const formData = {
                action: 'save_remedial',
                student_id: studentId,
                nilai: nilai,
                catatan: catatan,
                nonce: nonce
            };
            
            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert('Data remidial berhasil disimpan');
                        bootstrap.Modal.getInstance(document.getElementById('remedialModal')).hide();
                        location.reload();
                    } else {
                        alert('Error: ' + (response.data || 'Gagal menyimpan data'));
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat menyimpan data');
                }
            });
        };

        // ================================================
        // UTILITY FUNCTIONS
        // ================================================
        
        // Format number as currency
        window.formatCurrency = function(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(amount);
        };
        
        // Export data to Excel or PDF
        function exportData(format) {
            const table = $('table');
            if (table.length === 0) {
                alert('Tidak ada data untuk diexport');
                return;
            }
            
            if (format === 'excel') {
                exportTableToExcel('data');
            } else if (format === 'pdf') {
                window.print();
            }
        }
        
        // Export table to Excel
        function exportTableToExcel(tableID) {
            // Get table HTML
            const table = $('table').get(0);
            if (!table) {
                alert('Tidak ada tabel untuk diexport');
                return;
            }
            
            // Create new workbook (simple method using html)
            let html = '<table>';
            $(table).find('tr').each(function() {
                html += '<tr>';
                $(this).find('th, td').each(function() {
                    const cell = $(this);
                    if (cell.is(':hidden') === false) {
                        html += '<td>' + cell.text().trim() + '</td>';
                    }
                });
                html += '</tr>';
            });
            html += '</table>';
            
            // Create blob and download
            const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'data-' + new Date().toISOString().split('T')[0] + '.xls';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // ================================================
        // TABLE INTERACTIONS
        // ================================================
        
        // Row click navigation
        $(document).on('click', 'tbody tr[data-url]', function() {
            const url = $(this).data('url');
            window.location.href = url;
        });
        
        // Table row hover effect
        $(document).on('mouseenter', 'table.table tbody tr', function() {
            $(this).addClass('table-active');
        }).on('mouseleave', 'table.table tbody tr', function() {
            $(this).removeClass('table-active');
        });

        // ================================================
        // FORM VALIDATIONS
        // ================================================
        
        // Bootstrap form validation
        const forms = document.querySelectorAll('form');
        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });

        // ================================================
        // SEARCH & FILTER
        // ================================================
        
        // Real-time table search
        $(document).on('keyup', '[data-table-search]', function() {
            const searchVal = $(this).val().toLowerCase();
            const targetTable = $(this).data('table-search');
            
            $(targetTable).find('tbody tr').each(function() {
                const text = $(this).text().toLowerCase();
                $(this).toggle(text.indexOf(searchVal) > -1);
            });
        });

        // ================================================
        // SIDEBAR ACTIVE STATE
        // ================================================
        
        function setActiveSidebarLink() {
            const currentUrl = window.location.href;
            $('.portal-sidebar a.nav-link').each(function() {
                const linkUrl = $(this).attr('href');
                if (linkUrl && currentUrl.indexOf(linkUrl) > -1) {
                    $(this).addClass('active');
                } else {
                    $(this).removeClass('active');
                }
            });
        }
        
        setActiveSidebarLink();

        // ================================================
        // INITIALIZE TOOLTIPS & POPOVERS
        // ================================================
        
        // Bootstrap Tooltips
        $('[data-bs-toggle="tooltip"]').each(function() {
            new bootstrap.Tooltip(this);
        });
        
        // Bootstrap Popovers
        $('[data-bs-toggle="popover"]').each(function() {
            new bootstrap.Popover(this);
        });

        // ================================================
        // RESPONSIVE ADJUSTMENTS
        // ================================================
        
        $(window).on('resize', function() {
            if (window.innerWidth >= 768) {
                $('.portal-sidebar').removeClass('show');
            }
        });

        // ================================================
        // NOTIFICATION HANDLING
        // ================================================
        
        // Auto-dismiss alerts
        $('.alert:not(.alert-permanent)').each(function() {
            const alert = $(this);
            setTimeout(function() {
                alert.fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);
        });

    });

})(jQuery);
