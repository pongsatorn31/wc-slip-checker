(function ($) {
    'use strict';

    const WSC = {
        orderTotal: wscData.orderTotal,

        init: function () {
            this.findSlipImage();
        },

        findSlipImage: function () {
            let attempts = 0;
            const interval = setInterval(() => {
                attempts++;
                if (attempts > 15) {
                    clearInterval(interval);
                    return;
                }

                let header = $("h3:contains('สลิป')");
                if (!header.length) {
                    header = $(".woocommerce-order-data__heading:contains('สลิป')");
                }

                if (!header.length) return;

                const container = header.parent();
                let img = container.find('img');

                if (!img.length) {
                    img = container.find('a[href*=".jpg"], a[href*=".png"]').find('img');
                }

                if (img.length && !$('#wsc-card').length) {
                    clearInterval(interval);
                    this.injectUI(img);
                }
            }, 1000);
        },

        injectUI: function (img) {
            const html = `
                <div id="wsc-card" class="wsc-card">
                    <div class="wsc-header">
                        <span class="wsc-title">${wscData.i18n.verify}</span>
                        <span class="wsc-amount">${wscData.i18n.required}: <strong>${this.formatNumber(this.orderTotal)}</strong> ฿</span>
                    </div>
                    <div class="wsc-body">
                        <button type="button" id="wsc-btn" class="button button-secondary wsc-btn">
                            ${wscData.i18n.verify}
                        </button>
                        <div id="wsc-result" class="wsc-result"></div>
                    </div>
                </div>
                <div id="wsc-reader" style="display:none;"></div>
            `;

            img.closest('div').append(html);

            $('#wsc-btn').on('click', (e) => {
                e.preventDefault();
                this.verify(img.attr('src'));
            });
        },

        verify: function (imgUrl) {
            const btn = $('#wsc-btn');
            const result = $('#wsc-result');

            btn.prop('disabled', true).text(wscData.i18n.verifying);
            result.html(this.renderStatus('info', wscData.i18n.scanning));

            fetch(imgUrl)
                .then(res => res.blob())
                .then(blob => {
                    const file = new File([blob], 'slip.jpg', { type: 'image/jpeg' });
                    const qr = new Html5Qrcode('wsc-reader');
                    return qr.scanFile(file, true);
                })
                .then(decoded => {
                    result.html(this.renderStatus('info', wscData.i18n.sending));
                    return this.callAPI(decoded);
                })
                .then(res => {
                    btn.prop('disabled', false).text(wscData.i18n.retry);

                    if (res.success) {
                        this.renderSuccess(res.data);
                    } else {
                        result.html(this.renderStatus('error', res.data.message));
                    }
                })
                .catch(err => {
                    btn.prop('disabled', false).text(wscData.i18n.retry);
                    result.html(this.renderStatus('error', wscData.i18n.qrError));
                });
        },

        callAPI: function (qrData) {
            return $.ajax({
                url: wscData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'wsc_verify_slip',
                    nonce: wscData.nonce,
                    qr_data: qrData,
                },
            });
        },

        renderSuccess: function (data) {
            const amount = parseFloat(data.amount);
            const isShort = amount < this.orderTotal;
            const time = this.formatTime(data.transTime, data.transDate);

            let html = '';

            if (isShort) {
                const diff = this.orderTotal - amount;
                html = `
                    <div class="wsc-status wsc-status--error">
                        <div class="wsc-status-title">❌ ${wscData.i18n.amountShort} (${this.formatNumber(diff)} ฿)</div>
                        <table class="wsc-table">
                            <tr><td>${wscData.i18n.amount}:</td><td class="wsc-error-text"><strong>${this.formatNumber(amount)} ฿</strong></td></tr>
                            <tr><td>${wscData.i18n.orderAmount}:</td><td>${this.formatNumber(this.orderTotal)} ฿</td></tr>
                            <tr><td colspan="2" class="wsc-divider"></td></tr>
                            <tr><td>${wscData.i18n.sender}:</td><td>${data.sender.displayName}</td></tr>
                            <tr><td>${wscData.i18n.time}:</td><td>${time}</td></tr>
                        </table>
                    </div>
                `;
            } else {
                html = `
                    <div class="wsc-status wsc-status--success">
                        <div class="wsc-status-title">✓ ${wscData.i18n.verified}</div>
                        <table class="wsc-table">
                            <tr><td>${wscData.i18n.amount}:</td><td class="wsc-success-text"><strong>${this.formatNumber(amount)} ฿</strong></td></tr>
                            <tr><td>${wscData.i18n.sender}:</td><td>${data.sender.displayName}</td></tr>
                            <tr><td>${wscData.i18n.bank}:</td><td>${data.receivingBank}</td></tr>
                            <tr><td>${wscData.i18n.time}:</td><td>${time}</td></tr>
                        </table>
                    </div>
                `;
            }

            $('#wsc-result').html(html);
        },

        renderStatus: function (type, message) {
            const colorMap = {
                info: '#2271b1',
                error: '#d63638',
            };
            return `<div style="color: ${colorMap[type]}; padding: 8px 0;">${message}</div>`;
        },

        formatNumber: function (num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        },

        formatTime: function (time, date) {
            const t = time.substring(0, 5).replace(':', '.');
            const d = parseInt(date.substring(6, 8));
            const m = parseInt(date.substring(4, 6));
            return `${t} / ${d}-${m}`;
        },
    };

    $(document).ready(function () {
        WSC.init();
    });

})(jQuery);
