import Alpine from 'alpinejs';

const money = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));

const voiceRecorder = () => ({
    supported: Boolean(window.SpeechRecognition || window.webkitSpeechRecognition),
    status: 'idle',
    transcript: '',
    interimTranscript: '',
    result: null,
    form: { category_id: '', amount: '', occurred_at: '', note: '' },
    error: '',
    recognition: null,
    finalTranscript: '',
    stopRequested: false,
    restartAttempts: 0,

    start() {
        if (!this.supported) {
            this.error = 'Browser ini belum mendukung input suara. Silakan gunakan catatan manual.';
            this.status = 'error';
            return;
        }

        if (this.status === 'listening') return;

        this.finalTranscript = '';
        this.interimTranscript = '';
        this.transcript = '';
        this.result = null;
        this.error = '';
        this.stopRequested = false;
        this.restartAttempts = 0;
        this.status = 'listening';
        this.listen();
    },

    listen() {
        const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = new Recognition();
        this.recognition = recognition;
        recognition.lang = 'id-ID';
        recognition.continuous = true;
        recognition.interimResults = true;
        recognition.maxAlternatives = 1;

        recognition.onstart = () => {
            if (!this.stopRequested) this.status = 'listening';
        };

        recognition.onresult = (event) => {
            if (this.status !== 'listening') return;

            let interim = '';

            for (let index = event.resultIndex; index < event.results.length; index++) {
                const text = event.results[index][0].transcript;
                if (event.results[index].isFinal) {
                    this.finalTranscript += `${text} `;
                } else {
                    interim += text;
                }
            }

            this.interimTranscript = interim.trim();
            this.transcript = `${this.finalTranscript} ${this.interimTranscript}`.trim();
        };

        recognition.onerror = (event) => {
            if (['not-allowed', 'service-not-allowed', 'audio-capture'].includes(event.error)) {
                this.stopRequested = true;
                this.status = 'error';
                this.error = 'Mikrofon tidak bisa digunakan. Izinkan akses mikrofon atau gunakan catatan manual.';
            }
        };

        recognition.onend = () => {
            if (this.stopRequested || this.status !== 'listening') {
                this.finish();

                return;
            }

            if (this.restartAttempts < 4) {
                this.restartAttempts++;
                setTimeout(() => {
                    if (this.stopRequested) return;

                    try {
                        recognition.start();
                    } catch {
                        this.finish();
                    }
                }, 250);

                return;
            }

            this.finish();
        };

        try {
            recognition.start();
        } catch {
            this.status = 'error';
            this.error = 'Mikrofon belum bisa dimulai. Coba lagi atau gunakan catatan manual.';
        }
    },

    stop() {
        this.stopRequested = true;

        if (this.recognition) {
            try {
                this.recognition.stop();
            } catch {
                this.finish();
            }

            return;
        }

        this.finish();
    },

    finish() {
        if (this.status !== 'listening') return;

        this.transcript = `${this.finalTranscript} ${this.interimTranscript}`.trim();
        this.recognition = null;

        if (!this.transcript) {
            this.status = 'idle';
            this.error = 'Tidak ada suara yang terekam. Coba lagi atau catat manual.';

            return;
        }

        this.parse();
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
        this.stopRequested = true;

        if (this.recognition) {
            try {
                this.recognition.abort();
            } catch {
                // The session is already closed.
            }
        }

        this.recognition = null;
        this.finalTranscript = '';
        this.interimTranscript = '';
        this.status = 'idle';
        this.transcript = '';
        this.result = null;
        this.error = '';
    },
});

Alpine.data('voiceRecorder', voiceRecorder);
