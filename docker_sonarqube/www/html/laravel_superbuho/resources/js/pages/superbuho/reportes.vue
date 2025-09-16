<template>
 <div>
    <div class="title">
      <h2>Reportes</h2>
    </div>
    <div class="row" v-show="cargando">
      <div class="col-md-4"></div>
      <div class="col-md-4">
        <img :src="`${publicPath}assets/img/cargando_letras.gif`" class="img-raised rounded-circle img-fluid">
      </div>
      <div class="col-md-4"></div>
    </div>
    <div class="container">
        <div class="row text-center">
          <div class="col-md-8 mx-auto">
            <h2>¿Quieres descargar algún reporte?</h2>
            <h4>Hola, ahora podrás descargar muchos reportes para sustentar tu actividad, solo preciona click en los botones de colores que deseas descargar y listo!</h4>
          </div>
          <div class="col-sm-8 col-md-6 mx-auto">
            <a :href="`${publicPath}reporte_hechos`" download="" class="btn btn-primary btn-lg">
              <i class="material-icons">note_add</i> Todos mis reportes
            </a>
          </div>
        </div>
        <br><br>
        <div class="row text-center" v-if="false">
          <div class="col-md-8 mx-auto">
            <h2>¿Deseas descargar todos tus locales?</h2>
            <h4>Si tienes la necesidad de descargar todos tus locales de votación, presiona click en el boton rojo, este reporte te mostrara quien te registro con el local y tambien los locales que te descontaron.</h4>
          </div>
          <div class="col-sm-8 col-md-5 mx-auto">
            <a :href="`${publicPath}reporte_locales`" download=""  class="btn btn-rose btn-upgrade btn-lg">
              <i class="material-icons">account_balance</i> Lista de locales
            </a>
          </div>
        </div>

        
        <div class="sharing-area text-center" v-if="false">
          <div class="row justify-content-center">
            <h3>Si deseas aqui hay algunos reportes extras!</h3>
          </div>
          <a id="twitter" class="btn btn-raised btn-twitter" href="https://twitter.com/CreativeTim" rel="nofollow">
            <i class="fa fa-twitter"></i>
            Usuario
          </a>
          <a id="facebook" class="btn btn-raised btn-facebook" href="https://www.facebook.com/CreativeTim" rel="nofollow">
            <i class="fa fa-facebook-square"></i>
            Sesiones
          </a>
          <a id="instagram" class="btn btn-raised btn-instagram" href="https://www.instagram.com/CreativeTimOfficial" rel="nofollow">
            <i class="fa fa-instagram"></i>
            Instagram
          </a>
          <a id="github" href="https://github.com/creativetimofficial/material-kit" target="_blank" class="btn btn-raised btn-github" rel="nofollow">
            <i class="fa fa-github"></i>
            Star
          </a>
        </div>
    </div>
 </div>
</template>

<script>
import {functions} from "../../functions.js";
export default {
    name : 'reportes',
    data () {
      return{
        cargando: true,
        publicPath: document.getElementById("getAsset").href,
        configuracion: {
            headers: {
                'content-type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        },
        links: {
            mis_registros: 'mis_registros',
            mis_colegios: 'mis_colegios',
            ofi_asignaciones: 'ofi_asignaciones',
        },
        yo_oficial: false
      }
    },
    mounted(){
      this.get_oficial();
    },
    methods:{
      get_oficial(){
        axios.post(this.publicPath+this.links.ofi_asignaciones)
        .then(response => {
            this.yo_oficial = response.data.data;
        }).catch(err => {    
            functions.alertas_error(err);
        }).finally(() => {
        });
      },
      mis_registros(){
            let ruta = this.publicPath+this.links.mis_registros;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
      },
      mis_colegios(){
            let ruta = this.publicPath+this.links.mis_colegios;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
      },
      Nodisponible(){
            Vue.swal({
                icon: 'info',
                title: 'Todavia no disponible',
                text: 'Al inicar las elecciones podrás tener acceso a esto!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
        },
    }
}
</script>

<style>

</style>