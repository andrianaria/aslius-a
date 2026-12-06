import './bootstrap';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import $ from 'jquery';
import installSelect2 from 'select2';
import toastr from 'toastr';
import Swal from 'sweetalert2';
import 'select2/dist/css/select2.css';
import 'toastr/build/toastr.css';
import 'sweetalert2/dist/sweetalert2.css';

// Dependencies are served by Vite; no CDN scripts or remote fonts are required.
window.$ = window.jQuery = $;
installSelect2(window, $);
window.toastr = toastr;
window.Swal = Swal;
window.Alpine = Alpine;
toastr.options = { closeButton: true, progressBar: true };

// Original short feedback tones replace unverified audio recordings.
window.rollRockTone = (kind) => {
    const AudioContext = window.AudioContext || window.webkitAudioContext;
    if (!AudioContext) return;
    const context = new AudioContext();
    const oscillator = context.createOscillator();
    const gain = context.createGain();
    oscillator.frequency.value = kind === 'success' ? 660 : 220;
    gain.gain.setValueAtTime(0.06, context.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.12);
    oscillator.connect(gain);
    gain.connect(context.destination);
    oscillator.start();
    oscillator.stop(context.currentTime + 0.12);
    oscillator.onended = () => context.close();
};

Alpine.plugin(focus);
Alpine.start();
document.dispatchEvent(new Event('rollrock:ready'));
