/*
 * Welcome to your app's main JavaScript file!
 *
 * We recommend including the built version of this JavaScript file
 * (and its CSS file) in your base layout (base.html.twig).
 */

// import 'tw-elements';
import * as te from 'tw-elements';

// any CSS you import will output into a single css file (app.css in this case)
import './styles/app.scss';

// start the Stimulus application
// import './bootstrap';

import {createApp} from "vue";
import Navbar from "@/index/components/navbar";
import Footer from "@/index/components/footer";
import {slider} from "@/js/slider";

createApp(Navbar).mount('#navbar');
createApp(Footer).mount('#footer');
slider();