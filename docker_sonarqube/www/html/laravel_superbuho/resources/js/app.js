require('./bootstrap');
window.Vue = require('vue');
import VueRouter from 'vue-router'
import VueFormWizard from 'vue-form-wizard'
import 'vue-form-wizard/dist/vue-form-wizard.min.css'
import InfiniteLoading from 'vue-infinite-loading';
//local registration
import {FormWizard, TabContent} from 'vue-form-wizard'
import 'vue-form-wizard/dist/vue-form-wizard.min.css'
import VueSweetalert2 from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import VueQrcode from '@chenfengyuan/vue-qrcode';
import vSelect from "vue-select";
const options = {
    confirmButtonColor: '#41b882',
    cancelButtonColor: '#ff7674',
  };
import {ServerTable, ClientTable, Event} from 'vue-tables-2';
Vue.use(ClientTable);

// import * as VueGoogleMaps from "vue2-google-maps";
// Vue.use(VueGoogleMaps, {
//   load: {
//     key: "AIzaSyDBLfc5N2lXwHBS_jAQatkfdizG49bGleM",
//     libraries: "places", 
//     installComponents: true
//   },
// });

Vue.use(VueRouter)
Vue.use(VueFormWizard)
Vue.use(FormWizard)
Vue.use(TabContent)
Vue.use(InfiniteLoading)
Vue.use(VueSweetalert2, options);


Vue.component(VueQrcode.name, VueQrcode);
Vue.component("v-select", vSelect);
Vue.component('superbuho-view', require('./pages/superbuho/view.vue').default);


import router from './routes'
import {functions} from './functions'
import Vue from 'vue';

const app = new Vue({
    el: '#app',
    router,
    functions
});
