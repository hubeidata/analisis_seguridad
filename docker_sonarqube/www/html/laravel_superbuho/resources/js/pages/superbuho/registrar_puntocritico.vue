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
              <h2 class="text-center title">Registro de punto critico</h2>
              <h4 class="text-center description">Sobre la ubicación.</h4>
              <form class="contact-form">
                <div class="row">
                    <div class="col-md-6">
                      <div class="form-group bmd-form-group">
                        *&nbsp;&nbsp; 
                        <label class="bmd-label-floating">Departamento</label>
                        <v-select v-model="registronuevo.departamento" :options="departamento" :reduce="departamento => departamento.id" label="descripcion" class="form-control" @input="on_change_departamentos"></v-select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group bmd-form-group">
                        *&nbsp;&nbsp;
                        <label class="bmd-label-floating">Provincia</label>
                        <v-select v-model="registronuevo.provincia" :options="provincia" :reduce="provincia => provincia.id" label="descripcion" class="form-control" @input="on_change_provincia"></v-select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group bmd-form-group">
                        *&nbsp;&nbsp;
                        <label class="bmd-label-floating">Distrito</label>
                        <v-select v-model="registronuevo.distrito" :options="distrito" :reduce="distrito => distrito.id" label="descripcion" class="form-control"></v-select>
                      </div>
                    </div>
                </div>
              </form>
             
            
              <h4 class="text-center description">Punto critico y Direccion.</h4>
              <form class="contact-form">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label for="exampleMessage" class="bmd-label-floating">Nombre del Punto critico {{ registronuevo.punto.length }} / 1000</label> 
                  <textarea type="text" class="form-control" rows="4" id="exampleMessage" v-model="registronuevo.punto"></textarea>
                </div>
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label for="exampleMessage" class="bmd-label-floating">Direccion del punto critico{{ registronuevo.direccion.length }} / 1000</label> 
                  <textarea type="text" class="form-control" rows="4" id="exampleMessage" v-model="registronuevo.direccion"></textarea>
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
export default {
    name : 'registrar_puntocritico',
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
        departamento: [],
        provincia: [],
        distrito: [],
        registronuevo: {
          departamento: 14,
          provincia: '',
          distrito: '',
          direccion: '',
          punto: '',
        },
        links: {
            getdepartamento: 'getdepartamento',
            getprovincia: 'getprovincia',
            getdistrito: 'getdistrito',
            getpuntoscriticos: 'getpuntoscriticos',
            newpoint: 'newpoint',
        },
        uno: false,
        dos: false,
        tres: false,
      }
    },
    mounted(){
       this.get_departamentos();
    },
    methods:{
      registrar_hecho(){
        if(this.registronuevo.direccion.length < 5 || this.registronuevo.punto.length < 5){
           return this.completa_form();
        }
        if(this.registronuevo.provincia == '' || this.registronuevo.distrito == ''){
           return this.completa_form();
        }
        this.cargando = true;
        let formData = new FormData();
        formData.append('departamento', this.registronuevo.departamento);
        formData.append('provincia', this.registronuevo.provincia);
        formData.append('distrito', this.registronuevo.distrito);
        formData.append('direccion', this.registronuevo.direccion);
        formData.append('punto', this.registronuevo.punto);
        axios.post(this.publicPath+this.links.newpoint,formData,this.configuracion)
          .then(response => {
            if(response.data.data){
              this.exitoso();
                  this.provincia = [];
                  this.distrito = [];
                  this.registronuevo.provincia = '';
                  this.registronuevo.distrito = '';
                  this.registronuevo.punto = '';
                  this.registronuevo.direccion = '';
            }else{
              this.Algo_Salio_mal();
            }
          }).catch(error => {
              console.log(error);
          }).finally(() => {
             this.cargando = false;
          });
      },

   
      get_departamentos(){
          axios.post(this.publicPath+this.links.getdepartamento)
          .then(response => {
              this.departamento = response.data.data;
          }).catch(error => {
              console.error(error);
          }).finally(() => {
              console.log("departamentos cargados");
          });
      },
      on_change_departamentos(){
        this.provincia = [];
        this.distrito = [];
        this.registronuevo.provincia = '';
        this.registronuevo.distrito = '';
        let formData = new FormData();
        formData.append('departamento', this.registronuevo.departamento);
          axios.post(this.publicPath+this.links.getprovincia,formData,this.configuracion)
          .then(response => {
              this.provincia = response.data.data;
          }).catch(error => {
              console.error(error);
          }).finally(() => {
              console.log("provincia cargada");
          });
      },
      on_change_provincia(){
        this.distrito = [];
        this.registronuevo.distrito = '';
        let formData = new FormData();
        formData.append('provincia', this.registronuevo.provincia);
          axios.post(this.publicPath+this.links.getdistrito,formData,this.configuracion)
          .then(response => {
              this.distrito = response.data.data;
          }).catch(error => {
              console.error(error);
          }).finally(() => {
              console.log("distritos cargados");
          });
      },
     
      Algo_Salio_mal(){
            Vue.swal({
                icon: 'info',
                title: 'Algo salio mal',
                text: 'Comprueba si se registro, salga del navegador y vuelva ingresar!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
      },
      nogeo(){
          Vue.swal({
              icon: 'info',
              title: 'No activaste tu geolocalizacion',
              text: 'Activa tu geolocalizacion y presiona el boton de volver a geolocalizar!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      completa_form(){
          Vue.swal({
              icon: 'info',
              title: 'completa el formulario',
              text: 'completa y llena todo el formulario antes de registrar, si el tamaño es menor a 5 no podrás registrar!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      exitoso(){
          Vue.swal({
              icon: 'success',
              title: 'Felicidades',
              text: 'registraste un nuevo punto critico!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      }
    }
}
</script>

<style lang="scss" scoped>
</style>