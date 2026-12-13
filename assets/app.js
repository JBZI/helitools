import './styles/app.scss';
import $ from 'jquery';
// this "modifies" the jquery module: adding behavior to it
// the bootstrap module doesn't export/return anything
import 'bootstrap';

// or you can include specific pieces
// import 'bootstrap/js/dist/tooltip.js';
// import 'bootstrap/js/dist/popover.js';

$(document).ready(function() {
    $('[data-toggle="popover"]').popover();
});
