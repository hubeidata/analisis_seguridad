<template>
    <div class="container">
        <div class="section section-contacts">
          <div class="row">
            <div class="col-md-8 ml-auto mr-auto">
              <h2 class="text-center title" v-text="$route.params.local">Work with us</h2>
              <div class="row" v-show="cargando">
                <div class="col-md-4"></div>
                <div class="col-md-4">
                  <img :src="`${publicPath}assets/img/cargando_oso.gif`" class="img-raised rounded-circle img-fluid">
                </div>
                <div class="col-md-4"></div>
              </div>
              <div class="form-group bmd-form-group" v-if="resumenes.length > 0">
                <h3>Agentes asignados al local</h3>
                  <div class="col-md-12" v-for="(item,index) in resumenes" :key="index">
                    <!-- Tabs with icons on Card -->
                    <div class="card card-nav-tabs" >
                      <div class="card-header card-header-success">
                        <!-- colors: "header-primary", "header-info", "header-success", "header-warning", "header-danger" -->
                        <div class="nav-tabs-navigation">
                          <div class="nav-tabs-wrapper">
                            <ul class="nav nav-tabs" data-tabs="tabs">
                              <li class="nav-item">
                                  Usuario que registro: {{item.idusuario_registra}}  && fecha de asignación: {{item.fechahoraregistra}}
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="card-body ">
                        <div class="tab-content text-center">
                          <div class="tab-pane active" id="profile">
                           <a class="nav-link active" data-toggle="tab">
                                  <i class="material-icons">face</i>
                                {{item.grado}}  {{item.apellidos_nombres}}
                                </a>
                            <p>{{item.unidad}}</p>
                            <p>Cip : {{item.idusuarios}}</p>
                            <p>telefono : {{item.telefono}}</p>
                            <p>Acciones : <a class="btn btn-danger"  v-on:click="borrar(item.context,index)"><span class="text-white">Eliminar Agente</span> </a></p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <br>
                    <!-- End Tabs with icons on Card -->
                  </div>
              </div>
              <div class="alert alert-danger" v-if="nohayregistros">
                  <div class="container">
                    <div class="alert-icon">
                      <i class="material-icons">error_outline</i>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true"><i class="material-icons">clear</i></span>
                    </button>
                    <b>Alerta :</b> No hay personal en este local ...
                  </div>
              </div>
            </div>
          </div>
        </div>
       
    </div>
</template>

<script>
import 'vue-select/dist/vue-select.css';
import {functions} from "../../functions.js";
export default {
    name : 'agentes_local',
    data () {
      return{
        cargando: true,
        nohayregistros : false,
        publicPath: document.getElementById("getAsset").href,
        configuracion: {
            headers: {
                'content-type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        },
        resumenes: [],
        links: {
            getagenteslocal: 'getagenteslocal',
            delete_asignaciones: 'delete_asignaciones',
        }
      }
    },
    mounted(){
      this.getresumenes();
      //this.geolocate();
    },
    methods:{
      borrar(servicio,index){
        let formData = new FormData();
        formData.append('servicio', servicio);
        axios.post(this.publicPath+this.links.delete_asignaciones,formData,this.configuracion)
          .then(response => {
             this.resumenes.splice(index,1);
             if( this.resumenes.length ==0){
              this.nohayregistros = true;
             }
            // console.log(response.data.data)
             this.$swal({
                icon: 'success',
                title: 'Felicidades',
                text: 'Eliminado Correctamente!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
            
          }).catch(err => {    
				      functions.alertas_error(err);
          });
      },
      getresumenes(){
        let formData = new FormData();
        formData.append('codigo', this.$route.params.codigo);
        axios.post(this.publicPath+this.links.getagenteslocal,formData,this.configuracion)
          .then(response => {
            console.log(response)
            this.cargando = false;
            this.resumenes = response.data.data;
            if(this.resumenes.length == 0){
              this.nohayregistros = true;
            }
          }).catch(err => {    
				      functions.alertas_error(err);
          });
      },
    }
}
</script>

<style>

</style>