import Swal from 'sweetalert2/dist/sweetalert2.js';
import 'sweetalert2/dist/sweetalert2.min.css';
import '../css/alerts.css';

const popup = Swal.mixin({
    confirmButtonColor: '#705532',
    cancelButtonColor: '#81756a',
    confirmButtonText: 'Oke',
    cancelButtonText: 'Batal',
    background: '#fffdf9',
    color: '#563e1d',
    heightAuto: false,
    customClass: { container: 'r2-alert-container', popup: 'r2-alert-popup' },
});

import { registerAlertController } from './alert-controller';

export function registerAlerts() {
    window.r2Alert = (text, icon = 'warning') => popup.fire({ titleText: 'Informasi', text, icon });
    return registerAlertController(popup);
}
