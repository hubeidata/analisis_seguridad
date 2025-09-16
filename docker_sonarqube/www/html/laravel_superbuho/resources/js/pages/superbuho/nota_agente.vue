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
              <h2 class="text-center title">Registro de nota de agente</h2>
                <div class="row">
                    <div class="col-md-6">
                      <div class="form-group bmd-form-group">
                        *&nbsp;&nbsp; 
                        <label class="bmd-label-floating">Plan</label>
                        <v-select v-model="registronuevo.plan" :options="planes" :reduce="planes => planes.idplan" label="descripcion" class="form-control"></v-select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group bmd-form-group">
                        *&nbsp;&nbsp; 
                        <label class="bmd-label-floating">Factores</label>
                        <v-select v-model="registronuevo.factores" :options="factores" :reduce="factores => factores.id" label="descripcion" class="form-control"></v-select>
                      </div>
                    </div>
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
                    <div class="col-md-12">
                       <div class="form-group bmd-form-group">
                        *&nbsp;&nbsp;
                        <label for="exampleMessage" class="bmd-label-floating">Asunto {{ registronuevo.asunto.length }} / 1000</label> 
                        <textarea type="text" class="form-control" rows="2" id="exampleMessage" v-model="registronuevo.asunto"></textarea>
                      </div>
                    </div>
                    <div class="col-md-12">
                       <div class="form-group bmd-form-group">
                        *&nbsp;&nbsp;
                        <label for="exampleMessage" class="bmd-label-floating">Contenido {{ registronuevo.contenido.length }} / 1000</label> 
                        <textarea type="text" class="form-control" rows="4" id="exampleMessage" v-model="registronuevo.contenido"></textarea>
                      </div>
                    </div>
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
                    <div class="col-md-6" v-if="imagenes.length < 3">
                        Imagenes
                        <input type="file" v-on:change="previewImage" accept="image/*" class="form-control" >
                    </div>
                     <div class="col-md-12">
                        <div class="container">
                          <img v-for="(item,index) in imagenes" :key="index" class="preview imagesNa p-2" :src="item.imagemini" v-on:click="deleteimagepreviw(index)" height="150px">
                        </div>
                        <p v-if="imagenes.length > 0">* presiona en la imagen para eliminar</p>
                    </div>
                </div>
            
              <form class="contact-form">
                <div class="row">
                  <div class="container" >
                      
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4 ml-auto mr-auto text-center pt-5">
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
        planes:[{
          idplan:'',
          descripcion:'Elecciones Octubre 2022'
        }],
        imagenes:[],
        geoposition: {},
        departamento: [],
          factores: [],
        provincia: [],
        distrito: [],
        registronuevo: {
          fecha: '',
          hora: '',
          asunto: '',
          contenido: '',
          departamento: '',
          provincia: '',
          distrito: '',
          plan: '',
          factores: ''
        },
        links: {
            getdepartamento: 'getdepartamento',
            getprovincia: 'getprovincia',
            getdistrito: 'getdistrito',
            getfactores: 'getfactores',
            guardarNA: 'guardarNA',
        },
        uno: false,
        dos: false,
        tres: false,
      }
    },
    mounted(){
        this.get_departamentos();
        this.get_factores();
        this.geolocate((e)=>{
          console.log(this.geoposition)
        });
        // console.log(this.geoposition)
    },
    methods:{
      registrar_hecho(){
        if(this.registronuevo.contenido.length < 5 || this.registronuevo.asunto.length < 5){
           return this.completa_form();
        }
        if(this.registronuevo.distrito == null || this.registronuevo.distrito == ''){
           return this.completa_form();
        }
         if(this.registronuevo.factores == null || this.registronuevo.factores == ''){
           return this.completa_form();
        }
        if(this.registronuevo.fecha == '' || this.registronuevo.hora == ''){
           return this.completa_form();
        }
       
        this.cargando = true;
        let formData = new FormData();
        formData.append('contenido', this.registronuevo.contenido);
        formData.append('asunto', this.registronuevo.asunto);
        formData.append('distrito', this.registronuevo.distrito);
        formData.append('fecha', this.registronuevo.fecha);
        formData.append('hora', this.registronuevo.hora);
        formData.append('plan', this.registronuevo.plan);
         formData.append('factores', this.registronuevo.factores);
        for (let i = 0; i < this.imagenes.length; i++) {
          // console.log(this.imagenes[i].imagedata);
            if(this.imagenes[i].imagedata){
                formData.append(`archivo_[${i}]`, this.imagenes[i].imagedata);
            }
        }
        if(this.geoposition.lat){
          formData.append('lat', this.geoposition.lat);
          formData.append('lng', this.geoposition.lng);
        }else{
           return this.nogeo();
        }
        
        axios.post(this.publicPath+this.links.guardarNA,formData,this.configuracion)
          .then(response => {
            const idNota = response.data.idNota;
            // for (let i = 0; i < this.imagenes.length; i++) {
            //   this.registrar_hecho_files(idNota,this.imagenes[i])
            // }
              this.exitoso();
            //       this.provincia = [];
            //       this.distrito = [];
            //       this.registronuevo.provincia = '';
            //       this.registronuevo.distrito = '';
            //       this.registronuevo.punto = '';
            //       this.registronuevo.direccion = '';
          }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
             this.cargando = false;
          });
      },
      registrar_hecho_files(idNota,file){
        this.cargando = true;
        let formData = new FormData();
        formData.append('idNota', idNota);
        // formData.append('file', file.imagename);
        // formData.append('file_name', file.imagedata);
        axios.post("https://dirin.policia.gob.pe/AgentesDirin/InsertNotasFiles_spw.php",formData,this.configuracion)
          .then(response => {
            console.log(response)
            if(response.data.idNota){
              this.exitoso();
                  this.provincia = [];
                  this.distrito = [];
                  this.registronuevo.provincia = '';
                  this.registronuevo.distrito = '';
                  this.registronuevo.contenido = '';
                  this.registronuevo.asunto = '';
            }else{
              this.Algo_Salio_mal();
            }
          }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
             this.cargando = false;
          });
      },
      get_departamentos(){
          axios.post(this.publicPath+this.links.getdepartamento)
          .then(response => {
              this.departamento = response.data.data;
          }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
              console.log("departamentos cargados");
          });
      },
      get_factores(){
        this.factores = [];
        axios.post(this.publicPath+this.links.getfactores)
        .then(response => {
            this.factores = response.data.data;
        }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
            console.table("factores cargados");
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
          }).catch(err => {    
				      functions.alertas_error(err);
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
          }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
              console.log("distritos cargados");
          });
      },
      previewImage(e) {
        let file = e.target.files[0];
        const name = file.name;
        const lastDot = name.lastIndexOf('.');
        const ext = name.substring(lastDot + 1);

        console.log( file);
        let File_Type = file.type;
        if (File_Type == "image/png" || File_Type == "image/jpeg" || File_Type == "image/jpg"  ) {
              // generarnombre
              var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
              var retVal = "";
              for (var i = 0, n = charset.length; i < 10; ++i) {
                  retVal += charset.charAt(Math.floor(Math.random() * n));
              }
              // renderizar y guardar en array
              var reader = new FileReader();
              reader.onload = (e) => {
                  this.imagenes.push({ 
                  imagemini: e.target.result,
                  imagedata: file,
                  imagename: retVal+"."+ext,
                });       
              }
              reader.readAsDataURL(file);
        }
      },
      deleteimagepreviw(e){
        this.imagenes.splice(e,1);
      },
      geolocate() {
       navigator.geolocation.getCurrentPosition((data) => {
          this.geoposition =  {
              lat: data.coords.latitude,
              lng: data.coords.longitude
            };
        }, (err) => {
          return this.nogeo();
        })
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
      completa_form(){
          this.$swal({
              icon: 'info',
              title: 'completa el formulario',
              text: 'completa y llena todo el formulario antes de registrar, si el tamaño es menor a 5 no podrás registrar!',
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
      }
    }
}
</script>

<style lang="scss" scoped>
.imagesNa:hover{
 background-color: red;
 box-shadow: 0 5px 20px 0px rgb(0 0 0 / 20%), 0 13px 24px -11px rgb(156 39 176 / 60%);
}
</style>