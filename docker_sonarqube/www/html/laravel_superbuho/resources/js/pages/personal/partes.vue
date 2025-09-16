<template>
<div>
  <hr>
  <router-link :to="{name:'secretario_personal'}"> 
    <button class="waves-effect waves-light btn btn-social-icon btn-dropbox"><i class="fa fa-mail-reply"></i> Regresar</button>
  </router-link>
  <hr>
  <div class="box">    
    <div class="box-header with-border">
        <h1>PARTES
        </h1>
    </div>
    <div class="box-body">
      <div class="container">    
            <section class="content" v-show="cargando == false">
                <div class="row">
                  <div class="col-12 col-lg-4">
                    <div class="box ribbon-box">
                      <div class="ribbon-two ribbon-two-primary"><span>BUSCAR</span></div>
                      <div class="box-header no-border p-0">		
                        <a data-toggle="modal" data-target="#modal-buscar">
                          <img class="img-fluid" :src="`${publicPath}images/pages/personal/parte_buscar.jpg`" alt="">
                        </a>		
                      </div>
                      <div class="box-body">
                          <div class="text-center">
                            <h3 class="my-10">BUSCAR PARTES</h3>
                          </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-lg-4">
                    <div class="box ribbon-box">
                      <div class="ribbon-two ribbon-two-danger"><span>CREAR</span></div>
                      <div class="box-header no-border p-0">				
                         <a data-toggle="modal" data-target="#modal-crear" v-on:click="modalcrearparte">
                          <img class="img-fluid" :src="`${publicPath}images/pages/personal/parte_crear.jpg`" alt="">
                        </a>		
                      </div>
                      <div class="box-body">                       
                          <div class="text-center">
                            <h3 class="my-10">CREAR PARTE</h3>
                          </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-lg-4">
                    <div class="box ribbon-box">
                      <div class="ribbon-two ribbon-two-warning"><span>EDITAR</span></div>
                      <div class="box-header no-border p-0">				
                         <a data-toggle="modal" data-target="#modal-editar">
                          <img class="img-fluid" :src="`${publicPath}images/pages/personal/parte_editar.jpg`" alt="">
                        </a>		
                      </div>
                      <div class="box-body">                       
                          <div class="text-center">
                            <h3 class="my-10">EDITAR PARTE</h3>
                          </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-lg-4">
                    <div class="box ribbon-box">
                      <div class="ribbon-two ribbon-two-dark"><span>BORRAR</span></div>
                      <div class="box-header no-border p-0">				
                         <a data-toggle="modal" data-target="#modal-borrar">
                          <img class="img-fluid" :src="`${publicPath}images/pages/personal/parte_borrar.jpg`" alt="">
                        </a>		
                      </div>
                      <div class="box-body">                       
                          <div class="text-center">
                            <h3 class="my-10">BORRAR PARTE</h3>
                          </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-lg-4">
                    <div class="box ribbon-box">
                      <div class="ribbon-two ribbon-two-dark"><span>DUPLICAR</span></div>
                      <div class="box-header no-border p-0">				
                         <a data-toggle="modal" data-target="#modal-duplicar">
                          <img class="img-fluid" :src="`${publicPath}images/pages/personal/duplicar.jpg`" alt="">
                        </a>		
                      </div>
                      <div class="box-body">                       
                          <div class="text-center">
                            <h3 class="my-10">DUPLICAR PARTE</h3>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
            </section>
            <section class="content" v-show="cargando == true">
              <img :src="`${publicPath}images/cargando.gif`">
            </section>
      </div>
    </div>
    <!-- Modal-Buscar -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-buscar" tabindex="-1">
      <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
        <h4 class="box-title text-white"><i class="fa fa-file-pdf-o fa-2x"></i> - ¿QUE FECHA DESEA BUSCAR Y DESCARGAR?</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
        <div class="form-group row">
          <label for="example-date-input" class="col-sm-2 col-form-label">Fecha</label>
          <div class="col-sm-10">
          <input class="form-control" type="date" @input="inputFechaBuscar">
          </div>
        </div>
        <br>
        <p>El reporte será en blanco si escojes una fecha que no creaste</p>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
        <table  class="float-right" >
        <tr>
          <td><button  v-on:click="DescargarParte()" type="button" class="btn btn-rounded btn-primary" v-if="boton_crear_parte"><i class="fa fa-file-pdf-o"></i> Descargar Parte Diario</button></td>
        </tr>
        <tr>
          <td><button  v-on:click="DescargarParteLista()" type="button" class="btn btn-rounded btn-primary" v-if="boton_crear_parte"><i class="fa fa-file-pdf-o"></i> Descargar Novedades del Parte Diario</button></td>
        </tr>
      </table>
        
       
        
        
        </div>
      </div>
      </div>
    </div>
    <!-- Modal-Crear -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-crear" tabindex="-1">
      <div class="modal-dialog bg-dark">
        <div class="modal-content ">
          <div class="box-header with-border">
              <h4 class="box-title text-white"><i class="si-doc si mr-15"></i>CREAR PARTE</h4>
          </div>
          <div class="modal-body" v-if="descuentos_aceptar == false">
            <div class="box-header with-border">
              <h4 class="box-title">Tienes descuentos programados</h4>
            </div>
            <div class="row">
                <div class="table-responsive">
                  <table class="table table-striped table-hover no-margin">
                    <thead>
                        <tr>
                        <th>Cip</th>
                        <!-- <th>Descuento</th> -->
                        <th>Fecha</th>
                        <!-- <th>Eliminar</th> -->
                        </tr>
                    </thead>
                    <tbody v-for="(datareg, indexreg) in descuentos" :key="indexreg">
                      <tr>
                        <td>{{datareg.cip}}</td>
                        <!-- <td>{{datareg.tipo_descuento}}</td> -->
                        <td>{{datareg.desde}} hasta {{datareg.fecha_hasta}}</td>
                        <!-- <td> <a class="waves-effect waves-light btn btn-danger btn-xs" v-on:click="Eliminar(datareg.iddescuentos,indexreg)"><i class="fa fa-barcode"></i> Eliminar</a></td> -->
                      </tr>
                    </tbody>
                  </table>
                </div>
            </div>
            <br>
            <div class="modal-footer">
                  <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
                  <router-link :to="{ name: 'secretario_personal_descuentos' }">
                    <button type="button" class="btn btn-rounded btn-success">Ir a mis descuentos</button>        
                  </router-link>
                  <button type="button" class="btn btn-rounded btn-primary float-right" v-on:click="inputAceptarDescuentos">Aceptar y Continuar</button>
            </div>
          </div>
          <div class="modal-body" v-if="descuentos_aceptar">
             <a class="text-white" :href="`${publicPath}configuraciones/configurar`"><i class="fa fa-folder-open-o" aria-hidden="true"></i> ¿Sin horarios?. Click para escojer tus propios horarios</a>
             <br>
             <hr>
            <div class="form-group row">
              <label class="col-sm-4 col-form-label">Horario por defecto</label>
              <div class="col-sm-8">
                <v-select v-model="horario_crear" :options="tipohorarios" :reduce="tipohorarios => tipohorarios.id" label="detalles" class="style-chooser"></v-select>
              </div>
            </div>
            <div class="form-group row" v-show="cargando_buscando_crear_parte == false">
               <label class="col-sm-4 col-form-label">Fecha del Parte</label>
                <div class="col-sm-8">
                    <input class="form-control" type="date" v-model="fecha_crear" @input="inputFechaCrear">
                </div>
            </div>
            <h1 class="mb-0 font-weight-500 text-info" v-show="cargando_buscando_crear_parte == true">
                     <img :src="`${publicPath}images/cargando3.gif`">
                </h1>
            <br>
            <div class="modal-footer">
              <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
              <!-- <router-link v-if="boton_crear_parte" :to="{ name: 'secretario_personal_partes_crear', params: { fecha: fecha_crear, horario: horario_crear, } }"> -->
              <button type="button" v-show="boton_crear_parte == true" v-on:click="crear_parte" class="btn btn-rounded btn-primary float-right">Crear Parte</button>
              <!-- </router-link> -->
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal-duplicar -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-duplicar" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
          <h4 class="box-title text-white"><i class="si-docs si mr-15"></i>¿QUE FECHA DESEA DUPLICAR?</h4>
          <button type="button" class="close" data-dismiss="modal">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>
          <div class="modal-body">
          <div class="form-group row">
            <label for="example-date-input" class="col-sm-2 col-form-label">Fecha Anterior</label>
            <div class="col-sm-10">
            <input class="form-control" type="date" @input="inputFechaBuscar">
            </div>
          </div>
          <div class="form-group row" v-if="boton_crear_parte">
            <label for="example-date-input" class="col-sm-2 col-form-label">Nueva Fecha</label>
            <div class="col-sm-10">
            <input class="form-control" type="date" v-model="fecha_nueva_duplicar">
            </div>
          </div>
          <br>
          <p>El reporte será en blanco si escojes una fecha que no creaste</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
            <button  v-on:click="inputFechaDuplicar()" type="button" class="btn btn-rounded btn-primary float-right" v-if="boton_crear_parte">DUPLICAR AHORA</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal-Editar -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-editar" tabindex="-1">
      <div class="modal-dialog bg-dark">
        <div class="modal-content ">
          <div class="box-header with-border">
              <h4 class="box-title text-white"><i class="si-note si mr-15"></i>EDITAR PARTE</h4>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Partes Disponibles</label>
              <div class="col-sm-8">
                <v-select v-model="fecha_creada" :options="partescreados" :reduce="partescreados => partescreados.fecha" label="fecha" class="style-chooser"></v-select>
              </div>
            </div>
          <br>
          </div>
          <div class="modal-footer">
          <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
          <button v-on:click="EditarParte()" class="btn btn-rounded btn-primary float-right">Editar</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal-Borrar -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-borrar" tabindex="-1">
      <div class="modal-dialog bg-dark">
        <div class="modal-content ">
          <div class="box-header with-border">
              <h4 class="box-title text-white"><i class="si-trash si mr-15"></i>BORRAR PARTE</h4>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Partes Disponibles</label>
              <div class="col-sm-8">
                <v-select v-model="fecha_creada" :options="partescreados" :reduce="partescreados => partescreados.fecha" label="fecha" class="style-chooser"></v-select>
              </div>
            </div>
          <br>
          </div>
          <div class="modal-footer">
          <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-rounded btn-primary float-right" v-on:click="BorrarParte()">Borrar</button>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
  

    
</template>

<script>
export default {
    name : 'secretario_personal_partes',
    data () {
        return{
            fecha_crear:'',
            horario_crear:0,
            tipohorarios: [],
            partescreados: [],
            fecha_creada: '',
            fecha_encontrada: '',
            fecha_nueva_duplicar: '',
            descuentos: [],
            cargando: false,
            descuentos_aceptar: false,
            boton_crear_parte: false,
            cargando_buscando_crear_parte: false,
            page:0,
            publicPath: document.getElementById("getAsset").src,
            configuracion: {
                headers: {
                    'content-type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
			      },
            links: {
              horarios : 'configuraciones/listar/mis_horarios',
              consultadescuentos: "gestion_personal/descuentos_sinpaginacion",
              consultar_existe_parte: "gestion_personal/consultar_existe_parte",
              eliminar_descuento: "gestion_personal/eliminar_descuento",
              partes_futuros: "gestion_personal/partes_creados_futuros",
              crear_partes: "gestion_personal/crear_nuevo_partes",
              duplicar_partes: "gestion_personal/duplicar_partes",
              eliminar_parte: "gestion_personal/eliminar_parte",
              ParteDiario : 'ParteDiario/',
              ParteDiarioLista: 'ParteDiario_ControLista/'
            }
        }
    },
    mounted(){
      axios.post(`${this.publicPath+this.links.horarios}`)
      .then(response => {
          this.tipohorarios = response.data.data;
      });
      axios.post(this.publicPath+this.links.consultadescuentos)
      .then((response) => {
          this.descuentos=response.data.data;
      });
      this.traer_partes_futuros();
    },
    methods:{
      traer_partes_futuros(){
        axios.post(this.publicPath+this.links.partes_futuros)
        .then((response) => {
            this.partescreados=response.data.data;
        });
      },
      crear_parte(){
         $('#modal-crear').modal('hide');
         if(this.horario_crear == null || this.horario_crear =='' || this.horario_crear==0){
           this.fecha_crear = "";
           return this.Actualizado_nohayhorario();
         }
         Vue.swal({
          title: `¿Deseas crear parte para el ${this.fecha_crear}?`,
          text: "Al confirmar, no se podrá revertir!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo crear nuevo parte!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            this.cargando = true;
            let formData = new FormData();
            formData.append('horario', this.horario_crear);
            formData.append('fecha', this.fecha_crear);
            axios.post(this.publicPath+this.links.crear_partes,formData,this.configuracion)
            .then(response => {
              this.traer_partes_futuros();
              this.cargando = false;
              if(response.data.respuesta == true){
                 this.$router.push({ name: 'secretario_personal_partes_editar', params: { fecha: this.fecha_crear } });
              }
            }).catch(error => {
              this.cargando = false;
					    this.Actualizado_error();
            });
          }
        })

      },
      inputFechaCrear(e){
        this.boton_crear_parte = false;
        this.cargando_buscando_crear_parte = true;
        let formData = new FormData();
        formData.append('fecha', e.target.value);
        axios.post(this.publicPath+this.links.consultar_existe_parte,formData,this.configuracion)
        .then((response) => {
          console.log(response);
          this.cargando_buscando_crear_parte = false;
          if(response.status == 200){
            if(response.data.total > 0){
              this.boton_crear_parte = false;
              Vue.swal({
                icon: 'error',
                title: 'Ya existe un parte...',
                text: 'Ya existe un parte con esta fecha, seleccione otra fecha!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
              });
            }else{
              this.boton_crear_parte = true;
              Vue.swal({
                icon: 'success',
                title: 'Correcto...',
                text: 'No existe un parte con esta fecha, ahora puedes crear un parte!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
              });
            }
          }else{
            this.boton_crear_parte = false;
            this.Actualizado_error();
          }
        }).catch(error => {
					    this.Actualizado_error();
               this.cargando_buscando_crear_parte = false;
        });
        this.fecha_crear = e.target.value;
      },
      inputFechaBuscar(e){
        let formData = new FormData();
        formData.append('fecha', e.target.value);
        axios.post(this.publicPath+this.links.consultar_existe_parte,formData,this.configuracion)
        .then((response) => {
          console.log(response);
          if(response.status == 200){
            if(response.data.total > 0){
              this.fecha_encontrada = e.target.value;
              this.boton_crear_parte = true;
              Vue.swal({
                icon: 'success',
                title: 'Parte encontrado...',
                text: 'Ya existe un parte con esta fecha!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
              });
            }else{
              this.fecha_encontrada = '';
              this.boton_crear_parte = false;
              Vue.swal({
                icon: 'error',
                title: 'No existe parte...',
                text: 'No existe un parte con esta fecha!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
              });
            }
          }else{
            this.fecha_encontrada = '';
            this.boton_crear_parte = false;
            this.Actualizado_error();
          }
        });
        this.fecha_crear = e.target.value;
      },
      inputFechaDuplicar(){
        $('#modal-duplicar').modal('hide');
         Vue.swal({
          title: `¿Desea duplicar el parte ${this.fecha_encontrada}, con esta nueva fecha ${this.fecha_nueva_duplicar}?`,
          text: "Al confirmar, no se podrá revertir!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo duplicar el parte!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            this.cargando = true;
            let formData = new FormData();
            formData.append('fecha_anterior', this.fecha_encontrada);
            formData.append('fecha_nueva_duplicar', this.fecha_nueva_duplicar);
            axios.post(this.publicPath+this.links.duplicar_partes,formData,this.configuracion)
            .then(response => {
              console.log(this.fecha_nueva_duplicar);
              // this.traer_partes_futuros();
              this.cargando = false;
              if(response.data.respuesta == true){
                 this.$router.push({ name: 'secretario_personal_partes_editar', params: { fecha: this.fecha_nueva_duplicar } });
              }else{
                this.Actualizado_error();
              }
            }).catch(error => {
              this.cargando = false;
					    this.Actualizado_error();
            });
          }
        })

        
      },
      inputAceptarDescuentos(){
        this.descuentos_aceptar = true;
      },
      modalcrearparte(){
        this.descuentos_aceptar = false;
        this.boton_crear_parte = false;

      },
      
      Actualizado_ok(){
        Vue.swal({
              icon: 'success',
              title: 'Correcto...',
              text: 'Los datos ingresados se actualizaron!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
        });
      },
      Actualizado_error(){
        Vue.swal({
              icon: 'error',
              title: 'Algo salio mal...',
              text: 'Los datos ingresados no son válidos!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
        });
      },
      Actualizado_nohayhorario(){
        Vue.swal({
              icon: 'info',
              title: 'Selecciona un horario por defecto...',
              text: 'Recuerda seleccionar y llenar todos los datos solicitados!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
        });
      },
      // Eliminar(dato,indice){
      //   Vue.swal({
      //     title: '¿Deseas Eliminarlo?',
      //     text: "Al confirmar, no se podrá revertir!",
      //     icon: 'warning',
      //     showCancelButton: true,
      //     confirmButtonColor: '#3085d6',
      //     cancelButtonColor: '#d33',
      //     confirmButtonText: 'Si, deseo eliminarlo!',
      //     cancelButtonText: 'Cancelar',
      //   }).then((result) => {
      //     if (result.value) {
      //       let identificador = dato;
      //       let formData = new FormData();
      //       formData.append('identificador', identificador);
      //       axios.post(this.publicPath+this.links.eliminar_descuento,formData,this.configuracion)
      //       .then(response => {
      //         if(response.status == 200){
      //           this.descuentos.splice(indice, 1);
      //           this.Actualizado_ok();
      //         }else{
      //           this.Actualizado_error();
      //         }
      //       });
      //     }
      //   })
      // },
      EditarParte(){
        $('#modal-editar').modal('hide');
        this.$router.push({ name: 'secretario_personal_partes_editar', params: { fecha: this.fecha_creada } });
      },
      BorrarParte(){
        $('#modal-borrar').modal('hide');
        Vue.swal({
          title: '¿Deseas Eliminarlo?',
          text: "Al confirmar, no se podrá revertir!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo eliminarlo!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            this.partescreados = [];
            this.cargando = true;
            let formData = new FormData();
            formData.append('fecha', this.fecha_creada);
            axios.post(this.publicPath+this.links.eliminar_parte,formData,this.configuracion)
            .then(response => {
                this.cargando = false;
                this.traer_partes_futuros();
                this.Actualizado_ok();
            }).catch(error => {
              this.cargando = false;
					    this.Actualizado_error();
            });
          }
        })
      },
      DescargarParte(){
        let ruta = this.publicPath+this.links.ParteDiario+this.fecha_encontrada;
        // window.open(ruta, '_blank');
        // window.open(ruta, 'Download');  
        window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
        window.focus();
      },
      DescargarParteLista(){
        let ruta = this.publicPath+this.links.ParteDiarioLista+this.fecha_encontrada;
        // window.open(ruta, '_blank');
        // window.open(ruta, 'Download');  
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
/* ::-webkit-calendar-picker-indicator {
    filter: invert(1);
} */
</style>