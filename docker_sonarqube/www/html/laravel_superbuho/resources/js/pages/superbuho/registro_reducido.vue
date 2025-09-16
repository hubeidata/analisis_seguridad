<template>
    <div class="container">
        <div class="section section-contacts">
          <div class="row">
            <div class="row" v-show="cargando">
                <div class="col-md-4"></div>
                <div class="col-md-4">
                  <img :src="`${publicPath}assets/img/cargando_oso.gif`" class="img-raised rounded-circle img-fluid">
                </div>
                <div class="col-md-4"></div>
              </div>
            <div class="col-md-8 ml-auto mr-auto" v-show="cargando == false">
              <h2 class="text-center title" v-text="$route.params.local">Work with us</h2>
              <h4 class="text-center description">Sobre el hecho.</h4>
              <form class="contact-form">
                <div class="form-group bmd-form-group">
                  * 
                  <label class="bmd-label-floating">Selecciona el factor</label>
                  <v-select v-model="registronuevo.motivo" :options="lista_motivos" :reduce="lista_motivos => lista_motivos.id" label="descripcion" class="form-control"></v-select>
                </div>
                <div class="form-group bmd-form-group">
                  *
                  <label for="exampleMessage" class="bmd-label-floating">Selecciona comisaria (Mostrando provincia del local)</label>
                  <v-select v-model="registronuevo.comisaria" :options="lista_comisarias" :reduce="lista_comisarias => lista_comisarias.id" label="descripcion" class="form-control"></v-select>
                </div>
                <div class="form-group bmd-form-group">
                  *
                  <label for="exampleMessage" class="bmd-label-floating">Descripción/Resumen {{ registronuevo.resumen.length }} / 499</label>
                  <textarea type="text" class="form-control" rows="4" id="exampleMessage" v-model="registronuevo.resumen"></textarea>
                </div>
                <div class="form-group bmd-form-group">
                    <div class="row">
                      <div class="col-md-6">
                          <div class="form-group bmd-form-group">
                              <input type="date" class="form-control" v-model="registronuevo.fecha">
                          </div>
                      </div>
                      <div class="col-md-6">
                          <div class="form-group bmd-form-group">
                              <input type="time" class="form-control" v-model="registronuevo.hora">
                          </div>
                      </div>
                    </div>
                </div>
                <div class="row">
                  <div class="col-md-4 ml-auto mr-auto text-center">
                    <button type="button" v-on:click="registrar_hecho" class="btn btn-rose btn-upgrade btn-lg">
                      <i class="material-icons">done_outline</i> Registrar
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
       
    </div>
</template>

<script>
import 'vue-select/dist/vue-select.css';
import {functions} from "../../functions.js";
export default {
    name : 'registro_reducido',
    data () {
      return{
        cargando: false,
        publicPath: document.getElementById("getAsset").href,
        configuracion: {
            headers: {
                'content-type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        },
        registronuevo:{
          motivo: null,
          comisaria: null,
          fecha: null,
          hora: null,
          resumen: "",
          latitude: null,
          longitud: null
        },
        links: {
            getcomisarias: 'getcomisarias',
            newhecho_reducido: 'newhecho_reducido',
            getFactoresReportes: 'getFactoresReportes'
        },
        lista_comisarias: [],
        lista_motivos: [],
      }
    },
    mounted(){
      console.log(this.$route.params);
      this.getcomisarias();
      this.geolocate();
      this.getFactores();
    },
    methods:{
       getFactores(){
        this.factores = [];
        axios.post(this.publicPath+this.links.getFactoresReportes)
        .then(response => {
            this.lista_motivos = response.data.data;
        }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
            console.table("factores cargados");
        });
      },
      registrar_hecho(){
        if (navigator.geolocation) navigator.geolocation.getCurrentPosition(position => {
            //Si es aceptada guardamos lo latitud y longitud
            if(position.coords.latitude){
              this.registronuevo.latitude = position.coords.latitude;
              this.registronuevo.longitud = position.coords.longitude;
            }else{
              this.nogeo();
            }
        }, function(error) {
            //Si es rechazada enviamos de error por consola
            this.nogeo();
            //return this.faltaubicacoin();
        });

        if(this.registronuevo.latitude == null || this.registronuevo.longitud == null){
          return this.nogeo();
        }
        if(this.registronuevo.fecha == null || this.registronuevo.hora == null){
          return this.nofechahora();
        }
     
        if(this.registronuevo.motivo == null || this.registronuevo.motivo == ''){
          return this.completa_form();
        }
        if(this.registronuevo.comisaria == null || this.registronuevo.comisaria == ''){
          return this.completa_form();
        }
        if(this.registronuevo.resumen.length == null || this.registronuevo.resumen.length == ''){
          return this.completa_form();
        }
        this.cargando = true;
        let formData = new FormData();
        formData.append('codigo', this.$route.params.codigo);
        formData.append('motivo', this.registronuevo.motivo);
        formData.append('comisaria', this.registronuevo.comisaria);
        formData.append('fecha', this.registronuevo.fecha);
        formData.append('hora', this.registronuevo.hora);
        formData.append('resumen', this.registronuevo.resumen);
        formData.append('latitude', this.registronuevo.latitude);
        formData.append('longitud', this.registronuevo.longitud);

        axios.post(this.publicPath+this.links.newhecho_reducido,formData,this.configuracion)
          .then(response => {
              this.registronuevo.tiporeporte = null;
              this.exitoso();
              this.$router.push({
                name: 'historial',
                params: { codigo: this.$route.params.codigo,local: this.$route.params.local }
              });
          }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
             this.cargando = false;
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
      getcomisarias(){
        let formData = new FormData();
        formData.append('codigo', this.$route.params.codigo);
        axios.post(this.publicPath+this.links.getcomisarias,formData,this.configuracion)
          .then(response => {
            this.lista_comisarias = response.data.data;
          }).catch(err => {    
				      functions.alertas_error(err);
          });
      },
      Algo_Salio_mal(){
            this.$swal({
                icon: 'info',
                title: 'Algo salio mal',
                text: 'Comprueba si se registro, salga del navegador y vuelva ingresar!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
      },
      nogeo(){
          this.$swal({
              icon: 'info',
              title: 'No activaste tu geolocalizacion',
              text: 'Activa tu geolocalizacion y presiona el boton de volver a geolocalizar!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      nofechahora(){
          this.$swal({
              icon: 'info',
              title: 'No tienes fecha y hora',
              text: 'Ingresa una fecha y hora!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      notrascendencia(){
          this.$swal({
              icon: 'info',
              title: 'No hay trascendencia',
              text: 'selecciona una trascendencia!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      completa_form_persona(){
          this.$swal({
              icon: 'info',
              title: 'completa el formulario',
              text: 'completa el formulario de personas antes de registrar!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      completa_form(){
          this.$swal({
              icon: 'info',
              title: 'completa el formulario',
              text: 'completa el formulario antes de registrar!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
       exitoso(){
          this.$swal({
              icon: 'success',
              title: 'Felicidades',
              text: 'Registro exitoso!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      geolocate() {
        if ("geolocation" in navigator){ 

        }else{
            
        }
        navigator.geolocation.getCurrentPosition(position => {
          this.registronuevo.latitude = position.coords.latitude;
          this.registronuevo.longitud = position.coords.longitude;
        });
      },
    }
}
</script>

<style lang="scss" scoped>
 input[type="date"]::-webkit-calendar-picker-indicator {
        background: transparent;
        bottom: 0;
        color: transparent;
        cursor: pointer;
        height: auto;
        left: 0;
        position: absolute;
        right: 0;
        top: 0;
        width: auto;
}
 input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        background: transparent;
        bottom: 0;
        color: transparent;
        cursor: pointer;
        height: auto;
        left: 0;
        position: absolute;
        right: 0;
        top: 0;
        width: auto;
}

 input[type="time"]::-webkit-calendar-picker-indicator {
        background: transparent;
        bottom: 0;
        color: transparent;
        cursor: pointer;
        height: auto;
        left: 0;
        position: absolute;
        right: 0;
        top: 0;
        width: auto;
}
</style>