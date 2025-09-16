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
                <h3>Requisitorias :</h3>
                <div class="alert alert-danger">
                  <div class="container">
                    <div class="alert-icon">
                      <i class="material-icons">error_outline</i>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true"><i class="material-icons">clear</i></span>
                    </button>
                    <b>Alerta :</b> Se recomienda verificar la vigencia de los requisitoriados ...
                  </div>
                </div>
                <br>
                  <div class="col-md-12" v-for="(item,index) in resumenes" :key="index">
                    <!-- Tabs with icons on Card -->
                    <div class="card card-nav-tabs" >
                      <div class="card-header card-header-warning">
                        <!-- colors: "header-primary", "header-info", "header-success", "header-warning", "header-danger" -->
                        <div class="nav-tabs-navigation">
                          <div class="nav-tabs-wrapper">
                            <ul class="nav nav-tabs" data-tabs="tabs">
                              <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab">
                                  <i class="material-icons">face</i>
                                  {{item.grupo_vip}}
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="card-body ">
                        <div class="tab-content text-center">
                          <div class="tab-pane active" id="profile">
                            <p> Nombre : {{item.nombres_apellidos}} </p>
                            <p> DNI : {{item.dni}} </p>
                            <p v-if="item.organizacion_politica != '' "> Organizacion : {{item.organizacion_politica}} </p>
                            <p> Cargo : {{item.cargo}} </p>
                            <p> Mesa sufragio : {{item.mesa_sufragio}} </p>
                            <p> Grupo : {{item.grupo_vip}} </p>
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
                    <b>Alerta :</b> No hay registros de personalidades vip en este local ...
                  </div>
              </div>

            </div>
          </div>
        </div>
       
    </div>
</template>

<script>
import 'vue-select/dist/vue-select.css';
export default {
    name : 'vips',
    data () {
      return{
        nohayregistros: false,
        cargando: true,
        publicPath: document.getElementById("getAsset").href,
        configuracion: {
            headers: {
                'content-type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        },
        resumenes: [],
        links: {
            getpersonalidades: 'getpersonalidades',
        }
      }
    },
    mounted(){
      this.getpersonalidades();
      //this.geolocate();
    },
    methods:{
      getpersonalidades(){
        let formData = new FormData();
        formData.append('codigo', this.$route.params.codigo);
        axios.post(this.publicPath+this.links.getpersonalidades,formData,this.configuracion)
          .then(response => {
            this.cargando = false;
            this.resumenes = response.data.data;
            if(this.resumenes.length == 0){
              this.nohayregistros = true;
            }
          });
      },
    }
}
</script>

<style>

</style>