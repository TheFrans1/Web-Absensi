/* File: resources/js/app.js */

import 'bootstrap';
import flatpickr from "flatpickr";

flatpickr(".datepicker-dmy", {
    dateFormat: "d/m/Y", // Ini yang memaksa format dd/mm/yyyy
    allowInput: true,     
});