import './styles/app.scss';
import $ from 'jquery';
// this "modifies" the jquery module: adding behavior to it
// the bootstrap module doesn't export/return anything
import 'bootstrap';

import { weight } from './js/weight';

$(document).ready(function() {
    //$('[data-toggle="popover"]').popover();
    weight();
});
