// core/speech.js
// ─────────────────────────────────────────────
// CORE SPEECH SYNTHESIS ENGINE (DÙNG CHUNG)
// ─────────────────────────────────────────────

window.coreSpeech = {
    /**
     * Engine TTS dùng chung qua Web Speech API
     * @param {string} text - Nội dung cần phát âm
     * @param {string} lang - Mã ngôn ngữ (vd: 'en-US', 'zh-CN')
     * @param {number} rate - Tốc độ đọc (mặc định 0.9)
     */
    speak(text, lang = 'en-US', rate = 0.9) {
        if (!window.speechSynthesis || !text) return;

        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
        }

        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = lang;
        utterance.rate = rate;
        utterance.pitch = 1.0;
        utterance.volume = 1;

        window.speechSynthesis.speak(utterance);
    },

    /**
     * Mở popup Google Dịch ở giữa màn hình
     * @param {string} text - Nội dung cần dịch
     * @param {string} sl - Ngôn ngữ nguồn ('en' hoặc 'zh-CN')
     * @param {string} tl - Ngôn ngữ đích (mặc định 'vi')
     */
    translatePopup(text, sl = 'en', tl = 'vi') {
        if (!text) return;

        const url = `https://translate.google.com/?sl=${sl}&tl=${tl}&text=${encodeURIComponent(text)}&op=translate`;
        const width = 800;
        const height = 700;
        const left = (screen.width - width) / 2;
        const top = (screen.height - height) / 2;

        const popup = window.open(
            url,
            'GoogleTranslatePopup',
            `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes,toolbar=no,location=no`
        );

        if (popup) popup.focus();
    },

    /**
     * Tải trước giọng nói để vượt qua hạn chế tương tác của trình duyệt
     */
    preloadVoice(lang = 'en-US') {
        if (!window.speechSynthesis) return;

        const utterance = new SpeechSynthesisUtterance('');
        utterance.lang = lang;
        window.speechSynthesis.speak(utterance);

        setTimeout(() => {
            window.speechSynthesis.cancel();
        }, 100);
    }
};