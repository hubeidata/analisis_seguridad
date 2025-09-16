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
                <h3>Reportes</h3>
                  <div class="col-md-12" v-for="(item,index) in resumenes" :key="index">
                    <!-- Tabs with icons on Card -->
                    <div class="card card-nav-tabs" >
                      <div class="card-header card-header-success">
                        <!-- colors: "header-primary", "header-info", "header-success", "header-warning", "header-danger" -->
                        <div class="nav-tabs-navigation">
                          <div class="nav-tabs-wrapper">
                            <ul class="nav nav-tabs" data-tabs="tabs">
                              <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab">
                                  <i class="material-icons">face</i>
                                  {{item.fechahoraregistro}}
                                </a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link active" :href="`https://google.com/maps/search/${item.latitud}%09${item.longitud}`" target="_blank">
                                  <i class="material-icons">person_pin_circle</i>
                                  Ubicación
                                </a>
                              </li>
                              <!--
                              <li class="nav-item">
                                <a class="nav-link active" :href="`https://google.com/maps/search/${item.latitud}%09${item.longitud}`" target="_blank"
                                <a class="nav-link active" data-toggle="tab">
                                  <i class="material-icons">people</i>
                                  Ver personas
                                </a>
                              </li> -->
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="card-body ">
                        <div class="tab-content text-center">
                          <div class="tab-pane active" id="profile">
                            <p>{{item.resumen}}</p>
                            <p>Usuario : {{item.usuario}} || Fecha Hecho : {{item.fecha_hecho}} {{item.hora_hecho}}</p>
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
                    <b>Alerta :</b> No hay registros de hechos en este local ...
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
    name : 'historial',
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
            resumenes: 'getresumenes',
        }
      }
    },
    mounted(){
      this.getresumenes();
      //this.geolocate();
    },
    methods:{
      getresumenes(){
        let formData = new FormData();
        formData.append('codigo', this.$route.params.codigo);
        axios.post(this.publicPath+this.links.resumenes,formData,this.configuracion)
          .then(response => {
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