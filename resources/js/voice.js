import Alpine from 'alpinejs';

const money = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));

const voiceRecorder = () => ({
    supported: Boolean(window.SpeechRecognition || window.webkitSpeechRecognition),
    status: 'idle',
    transcript: '',
    result: null,
    form: { category_id: '', amount: '', occurred_at: '', note: '' },
    error: '',

    start() {
        if (!this.supported) {
            this.error = 'Browser ini belum mendukung input suara. Silakan gunakan catatan manual.';
            this.status = 'error';
            return;
        }

        const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = new Recognition();
        recognition.lang = 'id-ID';
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;
        recognition.onstart = () => { this.status = 'listening'; this.error = ''; };
        recognition.onresult = (event) => {
            this.transcript = event.results[0][0].transcript;
            this.parse();
        };
        recognition.onerror = () => {
            this.status = 'error';
            this.error = 'Suara tidak terdengar. Coba lagi atau ketik manual.';
        };
        recognition.onend = () => {
            if (this.status === 'listening') this.status = 'idle';
        };
        recognition.start();
    },

    async parse() {
        this.status = 'parsing';
        try {
            const response = await fetch('/voice/parse', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ transcript: this.transcript }),
            });
            if (!response.ok) throw new Error('parse');
            this.result = await response.json();
            this.form = {
                category_id: this.result.category_id || '',
                amount: this.result.amount ? String(this.result.amount) : '',
                occurred_at: this.result.occurred_at,
                note: this.result.note || '',
            };
            this.status = 'review';
        } catch {
            this.status = 'error';
            this.error = 'Catatan belum bisa dibaca. Coba ucapkan lagi atau catat manual.';
        }
    },

    formattedAmount() {
        return money(this.form.amount);
    },

    async save() {
        if (!this.form.category_id || !this.form.amount || !this.form.occurred_at) return;
        this.status = 'saving';
        const body = new URLSearchParams({ ...this.form, source: 'voice', transcript: this.transcript });
        const response = await fetch('/transactions', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type': 'application/x-www-form-urlencoded' },
            body,
        });
        if (response.ok || response.redirected) window.location.href = '/';
        else { this.status = 'error'; this.error = 'Catatan belum tersimpan. Periksa kembali nominal dan kategori.'; }
    },

    cancel() {
        this.status = 'idle'; this.transcript = ''; this.result = null; this.error = '';
    },
});

Alpine.data('voiceRecorder', voiceRecorder);
