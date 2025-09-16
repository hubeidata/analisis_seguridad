<template>
<div>
    <hr>
    <router-link :to="{name:'secretario_personal'}"> 
        <button class="waves-effect waves-light btn btn-social-icon btn-dropbox"><i class="fa fa-mail-reply"></i> Regresar</button>
    </router-link>
    <hr>
    <div class="row" v-if="true">
     <div class="box">  
        <div class="box-header with-border">
            <h1 class="mb-0 font-weight-500">REPORTES DE UNIDAD</h1>
            <p class="text-info"> * Recuerda que los reportes estan ordenados por grado y por cip </p>
        </div>
        <div class="box-body">
            <!--
            <div class="col-md-12 col-12">
                <a :href="`${publicPath}personal_mi_unidad_enblanco`" target="_blank">
                    <div class="media align-items-center bg-primary mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>LISTA DE PERSONAL DE MI BANDEJA</strong></h4>
                        <p class="text-white">Reporte Pdf</p>
                        </div>
                    </div>	
                </a>			
			</div>-->
            <div class="col-md-12 col-12">
                <a :href="`${publicPath}personal_mi_unidad_enblanco`" target="_blank">
                    <div class="media align-items-center bg-success mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>BANDEJA DE PERSONAL EN EXCEL</strong></h4>
                        <p class="text-white">Reporte Excel</p>
                        </div>
                    </div>	
                </a>			
			</div>
            <!--
            <div class="col-md-12 col-12">
                <a :href="`${publicPath}personal_mi_unidad_enblanco`" target="_blank">
                    <div class="media align-items-center bg-info mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>REPORTE CONSOLIDADO DEL PARTE DIARIO DE LA DIVISION </strong></h4>
                        <p class="text-white">Reporte Pdf</p>
                        </div>
                    </div>	
                </a>			
			</div>
            <div class="col-md-12 col-12">
                <a :href="`${publicPath}personal_mi_unidad_enblanco`" target="_blank">
                    <div class="media align-items-center bg-danger mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>DIRECTORIO TELEFONICO DEL PERSONAL</strong></h4>
                        <p class="text-white">Reporte Pdf</p>
                        </div>
                    </div>	
                </a>			
			</div>
            
            <div class="col-md-12 col-12">
                <a :href="`${publicPath}personal_mi_unidad_enblanco`" target="_blank">
                    <div class="media align-items-center bg-warning mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>LISTA EN BLANCO DEL PERSONAL</strong></h4>
                        <p class="text-white">Reporte Excel</p>
                        </div>
                    </div>
                </a>				
			</div> -->
        </div>
     </div>
    </div>
    <div class="row">
     <div class="box">  
        <div class="box-header with-border">
            <h1 class="mb-0 font-weight-500">REPORTES DE DIVISION</h1>
            <p class="text-info"> * Recuerda que los reportes estan ordenados por grado y por cip </p>
        </div>
        <div class="box-body">
            <div class="col-md-12 col-12">
                <a data-toggle="modal" data-target="#modal-buscar-division">
                    <div class="media align-items-center bg-primary mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>PARTE DE DIVISION</strong></h4>
                        <p class="text-white">Reporte Pdf</p>
                        </div>
                    </div>	
                </a>			
			</div>
            <div class="col-md-12 col-12">
                <a data-toggle="modal" data-target="#modal-buscar-division-novedades">
                    <div class="media align-items-center bg-primary mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>PARTE DE NOVEDADES DE LA DIVISION</strong></h4>
                        <p class="text-white">Reporte Pdf</p>
                        </div>
                    </div>	
                </a>			
			</div>
            <div class="col-md-12 col-12">
                <a data-toggle="modal" data-target="#modal-buscar-lista-rancho">
                    <div class="media align-items-center bg-info mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>LISTA DE DISPONIBLES PARA TICKET DE RANCHO</strong></h4>
                        <p class="text-white">Reporte Pdf</p>
                        </div>
                    </div>	
                </a>			
			</div>
            <div class="col-md-12 col-12">
                <a data-toggle="modal" data-target="#modal-buscar-lista-rancho-firmar">
                    <div class="media align-items-center bg-info mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>LISTA PARA FIRMAR RECEPCIÓN DE TICKET DE RANCHO</strong></h4>
                        <p class="text-white">Reporte Pdf</p>
                        </div>
                    </div>	
                </a>			
			</div>
            <div class="col-md-12 col-12">
                <a v-on:click="DescargarRanchoFirmadoEscaneada" href="#">
                    <div class="media align-items-center bg-info mb-20">
                        <img class="avatar" :src="`${publicPath}images/pnp.png`" alt="...">
                        <div class="media-body">
                        <h4><strong>LISTA DE RANCHO ESCANEADO Y FIRMADO</strong></h4>
                        <p class="text-white">Reporte escaneado</p>
                        </div>
                    </div>	
                </a>			
			</div>
        </div>
     </div>
    </div>

    <!-- Modal-Buscar division-->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-buscar-division" tabindex="-1">
      <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
        <h4 class="box-title text-white">PARTE DE DIVISION. ¿QUE FECHA DESEA BUSCAR Y DESCARGAR?</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
        <div class="form-group row">
          <label for="example-date-input" class="col-sm-2 col-form-label">Fecha</label>
          <div class="col-sm-10">
          <input class="form-control" type="date" v-model="fecha_encontrada">
          </div>
        </div>
        <br>
        <p class="text-danger">El reporte será en blanco si escojes una fecha que no creaste</p>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
        <button  v-on:click="ParteDivision()" type="button" class="btn btn-rounded btn-primary" v-if="fecha_encontrada"><i class="fa fa-file-pdf-o"></i> Descargar Parte Diario</button>
        </div>
      </div>
      </div>
    </div>
    <!-- Modal-Buscar division novedades-->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-buscar-division-novedades" tabindex="-1">
      <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
        <h4 class="box-title text-white">PARTE NOVEDADES DE DIVISION. ¿QUE FECHA DESEA BUSCAR Y DESCARGAR?</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
        <div class="form-group row">
          <label for="example-date-input" class="col-sm-2 col-form-label">Fecha</label>
          <div class="col-sm-10">
          <input class="form-control" type="date" v-model="fecha_encontrada">
          </div>
        </div>
        <br>
        <p class="text-danger">El reporte será en blanco si escojes una fecha que no creaste</p>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
        <button  v-on:click="ParteDivisionNovedades()" type="button" class="btn btn-rounded btn-primary" v-if="fecha_encontrada"><i class="fa fa-file-pdf-o"></i> Descargar Parte Diario</button>
        </div>
      </div>
      </div>
    </div>
    <!-- Modal-Buscar division rancho-->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-buscar-lista-rancho" tabindex="-1">
      <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
        <h4 class="box-title text-white">PARTE DE DIVISION DISPONIBLES PARA TICKET DE RANCHO . ¿QUE FECHA DESEA BUSCAR Y DESCARGAR?</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
        <div class="form-group row">
          <label for="example-date-input" class="col-sm-2 col-form-label">Fecha</label>
          <div class="col-sm-10">
          <input class="form-control" type="date" v-model="fecha_encontrada">
          </div>
        </div>
        <br>
        <p class="text-danger">El reporte será en blanco si escojes una fecha que no creaste</p>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
        <button  v-on:click="ParteDiarioRanchoSinFirmar()" type="button" class="btn btn-rounded btn-primary" v-if="fecha_encontrada"><i class="fa fa-file-pdf-o"></i> Descargar Parte Diario</button>
        </div>
      </div>
      </div>
    </div>
    <!-- Modal-Buscar division rancho FIRMAR-->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-buscar-lista-rancho-firmar" tabindex="-1">
      <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
        <h4 class="box-title text-white">PARTE DE DIVISION PARA FIRMAR RECEPCION DE TICKET DE RANCHO. ¿QUE FECHA DESEA BUSCAR Y DESCARGAR?</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
        <div class="form-group row">
          <label for="example-date-input" class="col-sm-2 col-form-label">Fecha</label>
          <div class="col-sm-10">
          <input class="form-control" type="date" v-model="fecha_encontrada">
          </div>
        </div>
        <br>
        <p class="text-danger">El reporte será en blanco si escojes una fecha que no creaste</p>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
        <button  v-on:click="ParteDiarioRanchoParaFirmar()" type="button" class="btn btn-rounded btn-primary" v-if="fecha_encontrada"><i class="fa fa-file-pdf-o"></i> Descargar Parte Diario</button>
        </div>
      </div>
      </div>
    </div>
</div>
</template>

<script>
export default {
    name : 'secretario_personal_reportes',
    data () {
        return{
            publicPath: document.getElementById("getAsset").src,
            fecha_encontrada:'',
            links: {
                ParteDivision : 'ParteDivision/',
                ParteDivisionNovedades : 'ParteDivisionNovedades/',
                ParteDiarioRanchoSinFirmar : 'ParteDiario_DivisionListaRancho/',
                ParteDiarioRanchoParaFirmar: 'ParteDiario_DivisionListaRanchoParaFirmar/'
            }
        }
    },
    methods: {
        DescargarRanchoFirmadoEscaneada(){
            Vue.swal({
                icon: 'info',
                title: 'No disponible',
                text: 'Todavía estamos trabajando en esta opción!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
        },
        ParteDivision(){
            let ruta = this.publicPath+this.links.ParteDivision+this.fecha_encontrada;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
        },
        ParteDivisionNovedades(){
            let ruta = this.publicPath+this.links.ParteDivisionNovedades+this.fecha_encontrada;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
        },
        ParteDiarioRanchoSinFirmar(){
            let ruta = this.publicPath+this.links.ParteDiarioRanchoSinFirmar+this.fecha_encontrada;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
        },
        ParteDiarioRanchoParaFirmar(){
            let ruta = this.publicPath+this.links.ParteDiarioRanchoParaFirmar+this.fecha_encontrada;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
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

</style>