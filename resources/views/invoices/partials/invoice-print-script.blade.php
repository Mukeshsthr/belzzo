<script>
    if (typeof printInvoiceSection !== 'function') {
        function waitForInvoiceImages(container) {
            var imgs = container.querySelectorAll('img');
            var pending = Array.from(imgs).filter(function(img) {
                return img.src && img.src.indexOf('data:') !== 0 && !img.complete;
            });

            if (!pending.length) {
                return Promise.resolve();
            }

            return Promise.all(pending.map(function(img) {
                return new Promise(function(resolve) {
                    img.onload = resolve;
                    img.onerror = resolve;
                });
            }));
        }

        function domImageToDataUrl(img) {
            if (!img || !img.src) {
                return null;
            }

            if (img.src.indexOf('data:') === 0) {
                return img.src;
            }

            if (!img.complete || !img.naturalWidth) {
                return null;
            }

            try {
                var canvas = document.createElement('canvas');
                canvas.width = img.naturalWidth;
                canvas.height = img.naturalHeight;
                canvas.getContext('2d').drawImage(img, 0, 0);
                return canvas.toDataURL('image/png');
            } catch (e) {
                return null;
            }
        }

        function fetchImageAsDataUrl(url) {
            return fetch(url, { credentials: 'same-origin' })
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('Image fetch failed');
                    }
                    return response.blob();
                })
                .then(function(blob) {
                    return new Promise(function(resolve, reject) {
                        var reader = new FileReader();
                        reader.onload = function() { resolve(reader.result); };
                        reader.onerror = reject;
                        reader.readAsDataURL(blob);
                    });
                });
        }

        function embedInvoiceImages(source) {
            return waitForInvoiceImages(source).then(function() {
                var clone = source.cloneNode(true);
                var sourceImgs = source.querySelectorAll('img');
                var cloneImgs = clone.querySelectorAll('img');

                var tasks = Array.from(cloneImgs).map(function(cloneImg, index) {
                    var sourceImg = sourceImgs[index];
                    var embedded = domImageToDataUrl(sourceImg);

                    if (embedded) {
                        cloneImg.setAttribute('src', embedded);
                        return Promise.resolve();
                    }

                    if (!sourceImg || !sourceImg.src || sourceImg.src.indexOf('data:') === 0) {
                        return Promise.resolve();
                    }

                    return fetchImageAsDataUrl(sourceImg.src)
                        .then(function(dataUrl) {
                            cloneImg.setAttribute('src', dataUrl);
                        })
                        .catch(function() {
                            cloneImg.setAttribute('src', sourceImg.src);
                        });
                });

                return Promise.all(tasks).then(function() {
                    return clone.outerHTML;
                });
            });
        }

        function openInvoicePrintWindow(htmlContent) {
            var printStyles = [
                '@page { size: A4 portrait; margin: 2mm; }',
                '* { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; box-sizing: border-box; }',
                'html, body { margin: 0 !important; padding: 0 !important; background: #fff !important; text-align: center !important; }',
                '.invoice-print-center { display: inline-block; text-align: left; width: 650px; max-width: 650px; margin: 0 auto; }',
                '.belzzo-tax-invoice { box-shadow: none !important; width: 650px !important; max-width: 650px !important; margin: 0 auto !important; padding: 15px 5px 15px !important; }',
                '.belzzo-tax-invoice .notes-box .notes-title { color: #c9225f !important; font-size: 11px !important; font-weight: 700 !important; margin: 0 0 8px !important; padding-bottom: 6px !important; border-bottom: 1px solid #e8b8c8 !important; }',
                '.belzzo-tax-invoice .notes-list { margin: 0 !important; padding: 0 0 0 0 !important; font-size: 9px !important; color: #444 !important; line-height: 1.6 !important; }',
                '.belzzo-tax-invoice .notes-list li { margin-bottom: 5px !important; }',
                '.belzzo-tax-invoice .notes-list .note-highlight { color: #c9225f !important; font-weight: 600 !important; }',
                '.belzzo-tax-invoice .product-table thead th,',
                '.belzzo-tax-invoice .product-table thead th .th-inner { background-color: #c82f66 !important; color: #ffffff !important; }',
                '.belzzo-tax-invoice .summary-table tr.total-row td { background: #f9e8ef !important; color: #c9225f !important; }',
                '.belzzo-tax-invoice img { max-width: 100%; }'
            ].join('\n');

            var html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title></title>';
            html += '<style>' + printStyles + '</style></head><body>';
            html += '<div class="invoice-print-center">' + htmlContent + '</div>';
            html += '</body></html>';

            var blob = new Blob([html], { type: 'text/html;charset=utf-8' });
            var url = URL.createObjectURL(blob);
            var printWindow = window.open(url, '_blank');

            if (!printWindow) {
                URL.revokeObjectURL(url);
                alert('Please allow pop-ups to print the invoice.');
                return;
            }

            var cleanup = function() {
                URL.revokeObjectURL(url);
                try { printWindow.close(); } catch (e) {}
            };

            var triggerPrint = function() {
                setTimeout(function() {
                    printWindow.focus();
                    printWindow.print();
                    setTimeout(cleanup, 1200);
                }, 600);
            };

            printWindow.onload = triggerPrint;
            setTimeout(triggerPrint, 1800);
        }

        function printInvoiceSection(targetId) {
            var content = document.getElementById(targetId);
            if (!content) {
                window.print();
                return;
            }

            var btn = window.event && window.event.target ? window.event.target : null;
            if (btn) {
                btn.disabled = true;
                var oldText = btn.textContent;
                btn.textContent = 'Preparing...';
            }

            embedInvoiceImages(content)
                .then(function(htmlContent) {
                    openInvoicePrintWindow(htmlContent);
                })
                .catch(function() {
                    openInvoicePrintWindow(content.outerHTML);
                })
                .finally(function() {
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = oldText || 'Print Invoice';
                    }
                });
        }
    }
</script>
