<template>
  <div>
      <div class="content-header">
        <div class="d-flex align-items-center">
          <div class="mr-auto">
            <div class="d-inline-block align-items-center">
                <router-link :to="{name:'secretario_personal'}"> 
                <button class="waves-effect waves-light btn btn-social-icon btn-dropbox"><i class="fa fa-mail-reply"></i> Regresar</button>
                </router-link>
            </div>
          </div>
          <div class="right-title">
            <div class="d-flex mt-10 justify-content-end">
              <div class="d-lg-flex mr-20 ml-10 d-none">
                  <button type="button" class="waves-effect waves-light btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Reportes Rápidos</button>
                  <div class="dropdown-menu" style="will-change: transform;">
                      <a class="dropdown-item" v-on:click="DescargarParte">DESCARGAR PARTE DIARIO</a>
                      <a class="dropdown-item" v-on:click="DescargarParteLista">DESCARGAR LISTA DEL PERSONAL DEL PARTE DIARIO</a>
                      <!-- <a class="dropdown-item" href="#">Reporte Audita Lista</a> -->
                  </div>
              </div>
            </div>
          </div>
        </div>
		  </div>
     
      <div class="row" v-if="personal.length > 0">
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500"> LISTA DE PERSONAL</h1>
					  </div>
				    <div class="box-body">
                <table class="table no-margin">
                  <thead>
                      <tr>
                      <th>#</th>
                      <th>Cip</th>
                      <th>Nombre Completo</th>
                      <th>Horario Inicio</th>
                      <th>Hora Salida</th>
                      <th width='25%'>Acciones</th>
                      </tr>
                  </thead>
                  <tbody v-for="(datareg, indexreg) in personal" :key="indexreg">
                      <tr >
                        <td>
                          {{indexreg+1}}
                        </td>
                        <td>
                          {{datareg.cip}}
                        </td>
                        <td class="text-success">
                          {{datareg.nombre}}
                        </td>
                        <td>
                          <span class="text-warning" v-if="datareg.horario==44">Teletrabajo: </span>{{datareg.entrada}}
                        </td>
                        <td>
                           <span class="text-warning" v-if="datareg.horario==44">Teletrabajo: </span>{{datareg.salida}}
                        </td>
                        <td>
                              <a class="btn btn-primary" v-on:click="abri_modal(indexreg,1)"><i class="fa fa-hand-paper-o"></i> 
                                Pasar Lista 
                              </a>
                        </td>
                      </tr>
                      
                  </tbody>
                 
                </table>
					  </div>
				</div>
			</div>

      <div class="row" v-if="pasaron_lista.length > 0">
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500">PERSONAL QUE PASO LISTA</h1>
					  </div>
				      <div class="box-body">
                <table class="table no-margin">
                  <thead>
                      <tr>
                      <th>#</th>
                      <th>Cip</th>
                      <th>Nombre Completo</th>
                      <th>Horario Inicio</th>
                      <th>Hora Salida</th>
                      <th>Situacion</th>
                      <th width='25%'>Acciones</th>
                      </tr>
                  </thead>
                  <tbody v-for="(datareg, indexreg) in pasaron_lista" :key="indexreg">
                      <tr >
                        <td>
                          {{indexreg+1}}
                        </td>
                        <td>
                          {{datareg.cip}}
                        </td>
                        <td>
                          {{datareg.nombre}}
                        </td>
                        <td>
                          <span class="text-warning" v-if="datareg.horario==44">Teletrabajo: </span>{{datareg.entrada}}
                        </td>
                         <td>
                          <span class="text-warning" v-if="datareg.horario==44">Teletrabajo: </span>{{datareg.salida}}
                        </td>
                        <td>
                          <p v-if="datareg.estado == '' ">Esperando pasar lista</p>
                          <p class="text-success" v-if="datareg.estado == 1">Presente</p>
                          <p class="text-danger" v-if="datareg.estado == 2">Falto</p>
                          <p class="text-warning" v-if="datareg.estado == 3">No Presente a la Lista</p>
                        </td>
                        <td>
                              <a class="btn btn-danger" v-on:click="abri_modal(indexreg,2)"><i class="fa fa-hand-paper-o"></i> 
                                Volver a pasar Lista
                              </a>
                        </td>
                      </tr>
                      
                  </tbody>
                 
                  </table>
					  </div>
				</div>
			</div>

      <div class="row">
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500"> DESCUENTOS</h1>
					  </div>
				      <div class="box-body">
                <table class="table no-margin">
                  <thead>
                      <tr>
                      <th>#</th>
                      <th>Cip</th>
                      <th>Nombre Completo</th>
                      <th>Situación</th>
                      <th>Motivo</th>
                      </tr>
                  </thead>
                  <tbody v-for="(datareg, indexreg) in descuentos" :key="indexreg">
                      <tr >
                        <td>
                          {{indexreg+1}}
                        </td>
                        <td>
                          {{datareg.cip}}
                        </td>
                        <td>
                          {{datareg.nombre}}
                        </td>
                        <td>
                              <a class="text-danger">
                                 {{datareg.descuento}}
                              </a>
                        </td>
                        <td>
                                 {{datareg.motivo}}
                        </td>
                      </tr>
                      
                  </tbody>
                 
                  </table>
					  </div>
				</div>
			</div>


      <div class="modal modal-fill fade" data-backdrop="false" id="modal-pasar-lista" tabindex="-1">
        <div class="modal-dialog bg-dark">
          <div class="modal-content ">
            <div class="box-header with-border">
                <h4 class="box-title text-white"><i class="si-trash si mr-15"></i>PASAR LISTA</h4>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="example-search-input" class="col-sm-2 col-form-label">Personal</label>
                <div class="col-sm-10">
                  <a class="form-control" type="text" v-text="personal_seleciona.nombre"></a>
                </div>
              </div>
              <div class="form-group row">
                <label for="example-search-input" class="col-sm-2 col-form-label">Situacion</label>
                <div class="col-sm-10">
                <v-select v-model.number="tipo_listaid" :options="tipo_lista" :reduce="tipo_lista => tipo_lista.extracto" label="descripcion" class="style-chooser"></v-select>
                </div>
              </div>
              <div class="form-group row">
                <label for="example-search-input" class="col-sm-2 col-form-label">Novedades</label>
                <div class="col-sm-10">
                  <input class="form-control" type="text" v-model.trim="novedades">
                </div>
              </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-rounded btn-primary float-right" v-if="tipo_registro == 1" v-on:click="registrar_lista">Pasar lista</button>
            <button type="button" class="btn btn-rounded btn-primary float-right" v-if="tipo_registro == 2" v-on:click="registrar_nueva_lista">Pasar Nueva lista</button>
            </div>
          </div>
        </div>
      </div>

    
  </div>
</template>

<script>
export default {
    name : 'secretario_personal_lista',
    data () {
        return{
            tipo_registro: 0,
            personal_seleciona_indice: '',
            tipo_listaid: 0,
            novedades: 'S/N',           
            personal_seleciona: {},
            personal:[],
            tipo_lista:[],
            pasaron_lista:[],
            descuentos:[],
            publicPath: document.getElementById("getAsset").src,
            configuracion: {
                headers: {
                    'content-type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            },
          links:{
            pasar_lista : 'apiweb/personal/pasarlista',
            lista_personal : 'personal/pasar_lista_personal',
            pasaron_lista: 'personal/pasar_lista_personal_pasaron',
            personal_descuen_lista:'personal/pasar_lista_personal_descuentos',
            registrar_lis: 'personal/registrar_lista',
            ParteDiario : 'ParteDiario/',
            ParteDiarioLista: 'ParteDiario_ControLista/'
          }

        }
    },
    mounted() {
      this.api_pasar_lista();
      this.personal_lista();
      this.personal_lista_pasaron();
      this.personal_lista_descuentos();
    },
    methods: {
      DescargarParte(){
        let date = new Date()
        let day = date.getDate()
        let month = date.getMonth() + 1
        let year = date.getFullYear()
        if(month < 10){
          month = `0${month}`;
        }
        if(day < 10){
          day = `0${day}`;
        }
        let fecha = `${year}-${month}-${day}`;
        let ruta = this.publicPath+this.links.ParteDiario+fecha;
        // window.open(ruta, '_blank');
        // window.open(ruta, 'Download');  
        window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
        window.focus();
      },
      DescargarParteLista(){
        let date = new Date()
        let day = date.getDate()
        let month = date.getMonth() + 1
        let year = date.getFullYear()
        if(month < 10){
          month = `0${month}`;
        }
        if(day < 10){
          day = `0${day}`;
        }
        let fecha = `${year}-${month}-${day}`;
        let ruta = this.publicPath+this.links.ParteDiarioLista+fecha;
        // window.open(ruta, '_blank');
        // window.open(ruta, 'Download');  
        window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
        window.focus();
      },
      api_pasar_lista(){
         axios.post(this.publicPath + this.links.pasar_lista)
            .then(response => {
                if(response.status == 200){
                    this.tipo_lista = response.data.data;
                }
            });

      },
      personal_lista(){
        axios.post(this.publicPath + this.links.lista_personal)
            .then(response => {
                if(response.status == 200){
                    this.personal = response.data.data;
                }
            });
      },
      personal_lista_pasaron(){
        axios.post(this.publicPath + this.links.pasaron_lista)
            .then(response => {
                if(response.status == 200){
                    this.pasaron_lista = response.data.data;
                }
            });
      },
      personal_lista_descuentos(){
        axios.post(this.publicPath + this.links.personal_descuen_lista)
            .then(response => {
                if(response.status == 200){
                    this.descuentos = response.data.data;
                }
            });
      },
      registrar_lista(){
        $('#modal-pasar-lista').modal('hide');
        if(this.tipo_listaid == 0 || this.personal_seleciona == {}){
           this.tipo_listaid= 0;
          return this.Actualizado_error();
        }else{
            let formData = new FormData();
            formData.append('tipo_lista', this.tipo_listaid);
            formData.append('novedades', this.novedades);
            formData.append('personal', this.personal_seleciona.extracto);
              axios.post(this.publicPath + this.links.registrar_lis, formData, this.configuracion)
                .then(response => {
                    this.personal.splice(this.personal_seleciona_indice, 1);
                    this.personal_lista_pasaron();
                    this.personal_seleciona_indice = '';
                    this.tipo_listaid= 0;
                    this.novedades= 'Sin novedad';
                    this.personal_seleciona= {};
                    this.Actualizado_ok();
                    this.tipo_registro = 0;
                });
        }
      },
      registrar_nueva_lista(){
        $('#modal-pasar-lista').modal('hide');
        if(this.tipo_listaid == 0 || this.personal_seleciona == {}){
           this.tipo_listaid= 0;
          return this.Actualizado_error();
        }else if(this.tipo_registro == 2 && this.personal.length > 0){
           this.tipo_listaid= 0;
          return this.Completar_lista_error();
        }else{
            let formData = new FormData();
            formData.append('tipo_lista', this.tipo_listaid);
            formData.append('novedades', this.novedades);
            formData.append('personal', this.personal_seleciona.extracto);
              axios.post(this.publicPath + this.links.registrar_lis, formData, this.configuracion)
                .then(response => {
                  this.personal_lista_pasaron();
                  this.personal_seleciona_indice = '';
                  this.tipo_listaid= 0;
                  this.novedades= 'S/N';
                  this.personal_seleciona= {};
                  this.Actualizado_ok();
                  this.tipo_registro = 0;
                });
        }
      },
      abri_modal(indice,tipo_registro){
        $('#modal-pasar-lista').modal('show');
        this.tipo_registro = tipo_registro;
        if(tipo_registro == 1){
          this.personal_seleciona= this.personal[indice];
        }else if(tipo_registro == 2){
          this.personal_seleciona= this.pasaron_lista[indice];
        }
        this.personal_seleciona_indice = indice;
      },
      Actualizado_ok() {
          Vue.swal({
              icon: 'success',
              title: 'Correcto...',
              text: 'Los datos ingresados son correctos!',
              footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
          });
      },
      Actualizado_error() {
          Vue.swal({
              icon: 'error',
              title: 'Algo salio mal...',
              text: 'Los datos ingresados no son válidos!',
              footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
          });
      },
      Completar_lista_error(){
          Vue.swal({
              icon: 'error',
              title: 'Pasa lista a todo el personal antes de volver a pasar lista...',
              text: 'Primero debes pasar lista a todo el personal y despues tendras opcion a volver pasar lista al personal!',
              footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
          });
      }
      
    }
}
</script>

<style>

</style>