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
        </div>
		  </div>
      <div class="row">
        <div class="box" v-if="habilitar_programar_descuento == true">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500"> PROGRAMAR DESCUENTO</h1>
            <p class="mb-0 font-weight-200">Este formulario no modifica partes creados</p>
					  </div>
				    <div class="box-body">
              <section v-if="habilitar_programar_descuento == true">
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label >Nombre :</label>
                      <input type="text" class="form-control" v-bind:readonly="true" v-bind:placeholder="registro.nombrecompleto"> 
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label >Cip :</label>
                      <input type="text" class="form-control" v-bind:readonly="true" v-bind:placeholder="registro.cip"> 
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label >Descuento a programar :</label>
                      <select class="custom-select form-control" v-model="registro.descuento">
                        <option v-for="(datadesc,index) in tipodescuento" :key="index" :value="datadesc.id">{{datadesc.descripcion}}</option>
                      </select> 
                    </div>
                  </div>
                </div>
                <div class="row" v-if="registro.descuento !=0">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="emailAddress1">Fecha Inicio :</label>
                      <input type="datetime-local" class="form-control" v-model="registro.fechainicio"> 
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="emailAddress1">Fecha Termino :<span> ( El día y la hora que retorna )</span></label>
                      <input type="datetime-local" class="form-control" v-model="registro.fechafin"> 
                    </div>
                  </div>
                  <div class="col-md-4" v-if="registro.descuento != 14">
                    <div class="form-group">
                      <label for="emailAddress1">¿Desea agregar al motivo? :</label> <span class="text-success">* Recomendable hasta : 20 caracteres</span>
                      <input type="text" class="form-control" v-model="registro.motivo"> 
                      <span v-if="registro.motivo.length < 21" class="text-success" >Caracteres Ingresado :  <a v-text="registro.motivo.length"></a></span> 
                      <span v-if="registro.motivo.length > 20" class="text-danger" > Excediste los caracteres permitidos :  <a v-text="registro.motivo.length"></a></span> 
                    </div>
                  </div>
                  <div class="col-md-4" v-if="registro.descuento == 16">
                    <div class="form-group">
                      <label for="emailAddress1">Unidad donde apoyará :</label>
                       <v-select v-model="registro.unidadapoyo" :options="unidades" :reduce="unidades => unidades.id" label="nombre" class="style-chooser"></v-select>
                    </div>
                  </div>
                </div>
                <div class="row" v-if="registro.descuento == 14">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Situación :</label>
                      <v-select v-model="registro.situacion_covid" :options="tiposituaicion" :reduce="tiposituaicion => tiposituaicion.id" label="descripcion" class="style-chooser"></v-select>
                    </div>
                  </div>
                  <div class="col-md-4" v-if="registro.situacion_covid == 1">
                    <div class="form-group">
                      <label for="emailAddress1">Tipo de Prueba :</label>
                      <v-select v-model="registro.subsituacion_covid" :options="tipoprueba" :reduce="tipoprueba => tipoprueba.id" label="descripcion" class="style-chooser"></v-select>
                    </div>
                  </div>
                  <div class="col-md-4" v-if="registro.situacion_covid == 2">
                    <div class="form-group">
                      <label for="emailAddress1">Motivo de Sospecha :</label>
                      <v-select v-model="registro.subsituacion_covid" :options="tiposospecha" :reduce="tiposospecha => tiposospecha.id" label="descripcion" class="style-chooser"></v-select>
                    </div>
                  </div>
                  <div class="col-md-4" v-if="registro.situacion_covid == 3">
                    <div class="form-group">
                      <label for="emailAddress1">Motivo de Riesgo :</label>
                        <v-select v-model="registro.subsituacion_covid" :options="tiporiesgo" :reduce="tiporiesgo => tiporiesgo.id" label="nombre" class="style-chooser"></v-select>
                    </div>
                  </div>
                </div>
                <div class="row" v-if="registro.descuento !=0">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="date1">¿Desea agregar al Observación? *No necesario</label> <span class="text-success">* Sugerido hasta : 200 caracteres / Error : 250</span>
                      <textarea type="text" class="form-control" v-model="registro.observaciones"> </textarea>
                      <span v-if="registro.observaciones.length < 201" class="text-success" >Caracteres Ingresado :  <a v-text="registro.observaciones.length"></a></span> 
                      <span v-if="registro.observaciones.length > 200" class="text-danger" >Excediste los caracteres permitidos :  <a v-text="registro.observaciones.length"></a></span> 
                    </div>
                    <div class="form-group">
                      <button type="button" class="btn btn-rounded btn-primary float-right" v-on:click="RegistrarProgramarDescuento()">Crear Descuento</button>
                      <button type="button" class="btn btn-rounded btn-danger" v-on:click="CancelarProgramarDescuento()">Cancelar</button>
                    </div>
                  </div>
                </div>
              </section>
					  </div>
				</div>
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500">  LISTA DE PERSONAL </h1>
					  </div>
				      <div class="box-body">
                <table class="table no-margin display responsive nowrap" style="width:100%" id="mipersonal_table">
                  <thead>
                      <tr>
                     <th>Nombre Completo</th>
                      <th>Cip</th>
                      <th>Dni</th>
                      <th>Cargo</th>
                      <th>Sede</th>
                      <th width='10%'>Acciones</th>
                      </tr>
                  </thead>
                  <tbody >
                      <tr v-for="(datareg, indexreg) in personal" :key="indexreg">
                        <td>
                          {{datareg.nombrecompleto}}
                        </td>
                        <td>
                          {{datareg.cip}}
                        </td>
                        <td>
                          {{datareg.dni}}
                        </td>
                        <td>
                          {{datareg.cargo}}
                        </td>
                        <td>
                          {{datareg.sede}}
                        </td>
                        <td>
                           <!-- <div class="btn-group-vertical"> -->
                               <router-link  class="btn btn-primary btn-xs" :to="{ name: 'secretario_personal_editar', params: { cip: datareg.cip } }">
                              <i class="fa fa-edit"></i> Editar Personal
                              </router-link>
                              
                              <a class="btn btn-info btn-xs" v-on:click="registro_familiar(datareg.contexto)"><i class="fa fa-barcode"></i> Registro Familiar</a>
                               <a class="btn btn-success btn-xs" v-on:click="fichadatos(datareg.contexto)"><i class="fa fa-file-pdf-o"></i> Ficha de datos </a>
                               <br>
                              <!-- <a class="btn btn-info"  v-on:click="fichadatos(datareg.cip)"><i class="fa fa-file-pdf-o"></i> Ficha de datos</a> -->
                              <a class="btn btn-warning btn-xs" v-on:click="Descuento(datareg.cip,datareg.nombrecompleto,indexreg)"><i class="fa fa-envelope"></i> Programar Descuento</a>
                              <a class="btn btn-danger btn-xs" v-on:click="Eliminar(datareg.contexto,indexreg)"><i class="fa fa-barcode"></i> Cambiado / eliminar</a>
                           <!--</div> -->
                        </td>
                      </tr>
                      
                  </tbody>                 
                  </table>
					  </div>
				</div>
			</div>
      <div class="modal modal-fill fade" data-backdrop="false" id="modal-eliminar" tabindex="-1">
        <div class="modal-dialog bg-dark">
            <div class="modal-content ">
                <div class="box-header with-border">
                    <h4 class="box-title text-white"><i class="si-note si mr-15"></i>CAMBIADO O ELIMINAR</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-form-label col-lg-4 text-light">EFECTIVO PNP :</label>
                        <div class="col-lg-8">
                            <span class="form-control" v-text="datos_cambiar.nombre_personal"></span>
                        </div>
                    </div>                   
                    <div class="form-group row">
                        <label class="col-form-label col-lg-4 text-light">SITUACION DEL PERSONAL :</label>
                        <div class="col-lg-8">
                            <v-select v-model="datos_cambiar.situacion" :options="cambio_situacion" :reduce="cambio_situacion => cambio_situacion.id" label="descripcion" class="style-chooser"></v-select>
                        </div>
                    </div>        
                    <div class="form-group row">
                        <label class="col-form-label col-lg-4 text-light">DOCUMENTO CON EL CUAL SALE CAMBIADO :</label>
                        <div class="col-lg-8">
                           <input type="file" v-on:change="handleFilesUploads" accept="application/pdf" class="form-control" >
                        </div>
                    </div>        
                     <div class="form-group row">
                        <label class="col-form-label col-lg-4 text-light">SIGLAS DEL DOCUMENTO DE CAMBIO:</label>
                        <div class="col-lg-8">
                           <input type="text" class="form-control" v-model.trim="cambio.siglas">
                        </div>
                    </div>
                     <div class="form-group row">
                        <label class="col-form-label col-lg-4 text-light">FECHA DEL DOCUMENTO DE CAMBIO:</label>
                        <div class="col-lg-8">
                           <input type="date" class="form-control" v-model.trim="cambio.fecha">
                        </div>
                    </div>   
                    <div class="form-group row">
                        <label class="col-form-label col-lg-4 text-light">¿ALGUNA OBSERVACION?:</label>
                        <div class="col-lg-8">
                           <input type="text" class="form-control" v-model.trim="datos_cambiar.observaciones">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">CERRAR</button>
                    <button type="button" class="btn btn-rounded btn-primary float-right" v-on:click="eliminar_personal">ELIMINAR</button>
                </div>
            </div>
        </div>
      </div>
  </div>
</template>

<script>
import datatables from 'datatables';
export default {
  name : 'secretario_personal_personal',
  data () {
      return{
          publicPath: document.getElementById("getAsset").src,
          configuracion: {
                headers: {
                    'content-type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
          },
          unidades:[],
          personal:[],
          tipodescuento:[],
          tiporiesgo:[],
          registro:{
            descuento:0,
            fechainicio:'',
            fechafin:'',
            motivo:'',
            observaciones:'S/O',
            cip:0,
            nombrecompleto:'',
            situacion_covid: 0,
            subsituacion_covid: 0,
            unidadapoyo: 0
          },
          habilitar_programar_descuento:false,
          cambio_situacion: [
               //{"id" : 0 , "descripcion" : "NO REGISTRA"},
               {"id" : 1 , "descripcion" : "EN ACTIVIDAD"},
               {"id" : 2 , "descripcion" : "CAMBIADO DE UNIDAD"},
               //{"id" : 3 , "descripcion" : "SOLAMENTE ELIMINAR DE MI BANDEJA"},
               {"id" : 4 , "descripcion" : "CAMBIADO FUERA DEL SIPOL"},
               {"id" : 5 , "descripcion" : "EN RETIRO"},
          ],
          tiposituaicion: [
               {"id" : 1 , "descripcion" : "PRUEBA POSITIVA"},
               {"id" : 2 , "descripcion" : "POR SOSPECHA"},
               {"id" : 3 , "descripcion" : "RIESGO"},
          ],
          tipoprueba: [
               {"id" : 1 , "descripcion" : "RAPIDA - SEROLOGICA"},
               {"id" : 2 , "descripcion" : "HISOPADO - MOLECULAR"},
          ],
          tiposospecha: [
               {"id" : 1 , "descripcion" : "SINTOMAS"},
               {"id" : 2 , "descripcion" : "FAMILIAR POSITIVO"},
               {"id" : 3 , "descripcion" : "COLEGA POSITIVO"},
          ],
          datos_cambiar:{
            contexto: 0,
            situacion: 0,
            indice_personal: '',
            nombre_personal : '',
            observaciones: ''
          },
           cambio:{
            fecha: '',
            siglas : '',
            doc: ''
          },
          links:{
            bandeja_personal : 'secretario/personal/consulta/lista',
            consulta_descuento : 'secretario/personal/consulta_cip/descuentos',
            consulta_detalles_descuentos : 'secretario/personal/personal_consulta_y_descuentos',
            tipodescuentos : 'api/tipodescuentos',
            tiporiesgo : 'api/tiporiesgo',
            eliminar_personal : 'secretario/personal/eliminar/lista',
            registrar_descuento: 'secretario/personal/crear_descuento',
            registro_familiar : 'registrofamiliar/paginaregistro/',
            ficha_datos: 'ficha_datos/'
          }
      }
  },
  mounted() {
    this.todo_mi_personal();
    this.obtener_tipodescuentos();
    this.obtener_tiporiesgo();
    this.get_unidades();
   
  },
  methods: {
    handleFilesUploads(e) {
            //var fileData = event.target.files[0];
             let fileData = e.target.files[0];
            this.fileName = fileData.name;
            this.fileSize = fileData.size;
            this.fileType = fileData.type;
            var File_Name = this.fileName;
            var File_Size = this.fileSize;
            var File_Type = this.fileType;
            var MB = File_Size / 1024 / 1024;
            if (File_Type == "application/pdf") {
                if (MB < 10) {
                        this.cambio.doc =  fileData;
                        console.log(this.cambio.doc);
                } else {
                    alert("Excede el tamaño");
                }
            } else {
                alert("No es un formato PDF.");
            }
    },
    get_unidades(){
          axios.get(`${this.publicPath}api/unidades`)
        .then(response => (this.unidades = response.data.data));
    },
    obtener_tipodescuentos(){
      axios.get(this.publicPath + this.links.tipodescuentos)
      .then((response) => {
          this.tipodescuento = response.data.data;
      });
    },
    obtener_tiporiesgo(){
      axios.get(this.publicPath + this.links.tiporiesgo)
      .then((response) => {
          this.tiporiesgo = response.data.data;
      });
    },
    todo_mi_personal(){
      axios.post(this.publicPath + this.links.bandeja_personal).then(response =>{
            this.personal = response.data.data;
            if(this.personal.length > 0){
              //setTimeout(() => {
                this.mipersonal_table();
              //},5000);
            }
      });
    },
    Eliminar(contexto,indice){
      $('#modal-eliminar').modal('show');
      this.datos_cambiar.contexto =  contexto;
      this.datos_cambiar.indice_personal =  indice;
      this.datos_cambiar.situacion =  1;
      this.datos_cambiar.nombre_personal =  this.personal[indice].nombrecompleto;
    },
    eliminar_personal(){
      if(this.datos_cambiar.situacion == 1 || this.datos_cambiar.situacion == 0 || this.cambio.siglas.length < 5 || this.cambio.fecha == '' || this.cambio.doc == ''){
        this.Actualizado_error();
      }else{
        let formData = new FormData();
        formData.append('contexto', this.datos_cambiar.contexto);
        formData.append('situacion', this.datos_cambiar.situacion);
        formData.append('doc', this.cambio.doc);
        formData.append('siglas', this.cambio.siglas);
        formData.append('fecha', this.cambio.fecha);
        formData.append('observaciones', this.datos_cambiar.observaciones);
        axios.post(this.publicPath + this.links.eliminar_personal,formData,this.configuracion)
        .then((response) => {
           $('#modal-eliminar').modal('hide');
            this.personal.splice(this.datos_cambiar.indice_personal, 1);
            this.eliminar_datos_cambiarI();
            this.Actualizado_ok();
        });
      }
    },
    Descuento(cip,nombres,indice){
      this.habilitar_programar_descuento = false;
      let formData = new FormData();
      formData.append('cip', cip);
		  axios.post(this.publicPath + this.links.consulta_descuento,formData,this.configuracion)
      .then((response) => {
        console.log(response);
        if(response.data.total > 0){
          Vue.swal({
            title: 'Tiene descuento programado',
            text: `Tienes ${response.data.total} descuento. Si deseas eliminar ese descuento debes confirmar a continuación`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ir a mi bandeja de descuentos para eliminarlo',
            cancelButtonText: 'Cerrar',
          }).then((result) => {
            if (result.value) {
               this.$router.push({
                  name: 'secretario_personal_descuentos'
              });
            }
          });
        }else{
          Vue.swal({
            title: `${nombres}, no tiene descuento`,
            text: `Necesitamos tu confirmación para abrir el formulario de creación de descuento`,
            icon: 'success',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Programar descuento',
            cancelButtonText: 'Cerrar',
          }).then((result) => {
            if (result.value) {
                  if(cip != 0){
                    window.scrollTo(0,0);
                    this.registro.nombrecompleto = nombres;
                    this.registro.cip = cip;
                    this.habilitar_programar_descuento = true;
                  }
            }
          });
        }
      });
      
    },    
    CancelarProgramarDescuento(){
      this.habilitar_programar_descuento = false;
      this.registro = {
            descuento:0,
            fechafranco:'',
            fechainicio:'',
            fechafin:'',
            motivo:'',
            observaciones:'S/O',
            cip:0,
            nombrecompleto:'',
            situacion_covid: 0,
            subsituacion_covid: 0
          };
    },
    RegistrarProgramarDescuento(){     
      if(this.registro.cip == 0 || this.registro.descuento.length == 0 || this.registro.fechainicio == '' || this.registro.fechafin == '' ){
        return this.Actualizado_error();
      }
      if(this.registro.motivo.length > 20 ){
        return Vue.swal({
            icon: 'error',
            title: 'Excediste los datos ingresados en motivo...',
            text: 'Los datos ingresados no son válidos!',
            footer: '<a class="text-danger">Si tienes algún problema comunicate con área de desarrollo</a>'
        });
      }
      if(this.registro.observaciones.length > 200 ){
        return Vue.swal({
            icon: 'error',
            title: 'Excediste los datos ingresados en observaciones...',
            text: 'Los datos ingresados no son válidos!',
            footer: '<a class="text-danger">Si tienes algún problema comunicate con área de desarrollo</a>'
        });
      }
      let formData = new FormData();
      formData.append('cip', this.registro.cip);
      formData.append('fechainicio', this.registro.fechainicio);
      formData.append('fechafin', this.registro.fechafin);
      formData.append('descuento', this.registro.descuento);
      formData.append('motivo', this.registro.motivo);
      formData.append('observaciones', this.registro.observaciones);
      formData.append('unidadapoyo', this.registro.unidadapoyo);
      if(this.registro.descuento == 14){
        if(this.registro.situacion_covid  == 0 || this.registro.situacion_covid  == '' || this.registro.subsituacion_covid == 0 || this.registro.subsituacion_covid == ''  ){
        return this.Actualizado_error();
      }
        formData.append('situacion_covid', this.registro.situacion_covid);
        formData.append('subsituacion_covid', this.registro.subsituacion_covid);
      }
      axios.post(this.publicPath + this.links.registrar_descuento,formData,this.configuracion).then(response =>{
          if(response.data.data == true){
            this.CancelarProgramarDescuento();
            this.Actualizado_ok();
          }else{
            this.Actualizado_error();
          }
      });
    },
    Actualizado_ok(){
      Vue.swal({
            icon: 'success',
            title: 'Correcto...',
            text: 'Los datos ingresados se actualizaron!',
            footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
      });
    },
    Actualizado_error(){
      Vue.swal({
            icon: 'error',
            title: 'Algo salio mal...',
            text: 'Los datos ingresados no son válidos!',
            footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
      });
    },
    fichadatos(contexto){
        //let route = this.$router.resolve({name: '/secretario/personal/personal_consulta_y_descuentos/',params: {cip: dato}});
        //window.open(route.href, '_blank');
        let ruta = this.publicPath+this.links.ficha_datos+window.btoa(contexto);
        window.open(ruta, '_blank');
    },
    eliminar_datos_cambiarI(){
      this.datos_cambiar = {
            contexto: 0,
            situacion: 0,
            indice_personal: '',
            nombre_personal : '',
            observaciones: 'S/O'
          };
    },
    registro_familiar(contexto){
        let ruta = this.publicPath+this.links.registro_familiar+window.btoa(contexto);
        window.open(ruta, '_blank');
        // window.open(ruta, 'Download');  
    },
    mipersonal_table(){
            $(document).ready( function () {
                $('#mipersonal_table').DataTable({
                    responsive: true,
                    searching: true,
                    info: true,
                    paging: true,
                    ordering: true,
                    language: {
                        "decimal": "",
                        "emptyTable": "No hay información",
                        "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                        "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
                        "infoFiltered": "(Filtrado de _MAX_ total entradas)",
                        "infoPostFix": "",
                        "thousands": ",",
                        "lengthMenu": "Mostrar _MENU_ Entradas",
                        "loadingRecords": "Cargando...",
                        "processing": "Procesando...",
                        "search": "Buscar:",
                        "zeroRecords": "Sin resultados encontrados",
                        "paginate": {
                            "first": "Primero",
                            "last": "Ultimo",
                            "next": "Siguiente",
                            "previous": "Anterior"
                        }
                    },
                });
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


</style>