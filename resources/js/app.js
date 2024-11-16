import '../../public/assets/vendor/libs/jquery/jquery.js';
import '../../public/assets/vendor/libs/popper/popper.js';
import '../../public/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js';
import './bootstrap';
import '../../public/assets/vendor/js/menu.js';

import './main'



import dayjs from 'dayjs';
import relativeTime from 'dayjs/plugin/relativeTime';

import './custom/streak-create.js'


window.dayjs = dayjs

dayjs.extend(relativeTime);
