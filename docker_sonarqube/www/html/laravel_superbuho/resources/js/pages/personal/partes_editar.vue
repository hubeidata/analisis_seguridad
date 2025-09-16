<template>
  <div>
      <div class="content-header">
        <div class="d-flex align-items-center">
          <div class="mr-auto">
            <div class="d-inline-block align-items-center">
                <router-link :to="{name:'secretario_personal_partes'}"> 
                <button class="waves-effect waves-light btn btn-social-icon btn-dropbox"><i class="fa fa-mail-reply"></i> Regresar</button>
                </router-link>
            </div>
          </div>
          <div class="right-title">
                <div class="d-flex mt-10 justify-content-end">
                    <div class="d-lg-flex mr-20 ml-10 d-none">
                        <a type="button" v-on:click="descargar()" class="waves-effect waves-light btn btn-info"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> Descargar Parte</a>
                    </div>
                </div>
            </div>
        </div>
		  </div>
        
         
      <div class="row">
        <div class="box">
          <div class="box-header">
            <h1 class="mb-0 font-weight-500">
                    <h3 class="text-info"> FECHA DE PARTE : {{fecha_latino}}</h3>
            </h1>
          </div>
          <!-- <div class="box-body">
            <div class="jumbotrom">
                <div id="parte_encargado_program">
                    <div class="alert alert-danger">
                      <h3> Hay personal registrado que no esta en el parte</h3>
                      <p> El personal que registras despues de crear el parte, no aparecerá en partes futuros</p>
                    </div>
                </div>
              </div>
          </div> -->
        </div>
      </div>
      <section class="content" v-show="cargando == true">
        <div class="row">
						<div class="box">
              <div class="box-header">
                <h1 class="mb-0 font-weight-500 text-info">
                     <img :src="`${publicPath}images/cargando3.gif`">
                </h1>
              </div>
						</div>
        </div>
      </section>

      <section class="content" v-show="personal_diponible.length > 0">
        <div class="row">
          <div class="col-lg-3 col-6">
					  <a class="box box-link-shadow text-center" v-on:click="accionar_encargado_lista()">
						<div class="box-body">
							<div class="font-size-24">{{encargado_lista.length}}</div>
							<span class="text-info">Encargados de pasar lista</span>
						</div>
						<div class="box-body bg-info">
							<p>
								<span class="mdi mdi-alarm-check font-size-30"></span>
							</p>
						</div>
					  </a>
				  </div>
          <div class="col-lg-3 col-6">
					  <a class="box box-link-shadow text-center" v-on:click="accionar_permanencia()">
						<div class="box-body">
							<div class="font-size-24">{{encargado_permanencia.length}}</div>
							<span class="text-warning">Permanencia o Servicio de dia</span>
						</div>
						<div class="box-body bg-warning">
							<p>
								<span class="mdi mdi-account-convert font-size-30"></span>
							</p>
						</div>
					  </a>
				  </div>
          <div class="col-lg-3 col-6">
					  <a class="box box-link-shadow text-center" v-on:click="accionar_disponibles()">
						<div class="box-body">
							<div class="font-size-24"> {{ personal_diponible.length }}</div>
							<span class="text-success">Personal disponible</span>
						</div>
						<div class="box-body bg-success">
							<p>
								<span class="mdi mdi-account-check font-size-30"></span>
							</p>
						</div>
					  </a>
				  </div>
          <div class="col-lg-3 col-6">
					  <a class="box box-link-shadow text-center" v-on:click="accionar_descuentos()">
						<div class="box-body">
							<div class="font-size-24">{{personal_descuento.length}}</div>
							<span class="text-danger">Descuentos</span>
						</div>
						<div class="box-body bg-danger">
							<p>
								<span class="mdi mdi-account-remove font-size-30"></span>
							</p>
						</div>
					  </a>
				  </div>
        </div>
      </section>
      <div class="row" v-show="ver_encargadolista == true">
        <div class="box">
          <div class="box-header">
            <h1 class="mb-0 font-weight-500 text-info"> ENCARGADOS DE PASAR LISTA</h1>
          </div>
          <div class="box-body">
            <table class="table" id="myTable" v-show="encargado_lista.length > 0">
                <thead>
                    <tr>
                        <th scope="col">CIP</th>
                        <th scope="col">NOMBRE</th>
                        <th scope="col">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(datareg, indexreg) in encargado_lista" :key="indexreg">
                        <th scope="row">
                            {{datareg.cip}}
                        </th>
                        <td>
                            {{datareg.nombrecompleto}}
                        </td>
                        <td>
                            <a class="btn btn-danger btn-block" v-on:click="eliminardelparte_pasalista(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="ti-trash" aria-hidden="true"></i> ELIMINAR ENCARGADO DE PASAR LISTA</a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="alert alert-danger" v-show="encargado_lista.length == 0">
              <h3> No hay encargado de pasar lisa</h3>
            </div>
          </div>
        </div>
			</div>
      <div class="row" v-show="ver_permanencia == true">
        <div class="box">
          <div class="box-header">
            <h1 class="mb-0 font-weight-500 text-warning">PERMANENCIA O SERVICIO DE DIA</h1>
          </div>
          <div class="box-body">
            <table class="table" id="myTable" v-show="encargado_permanencia.length > 0">
                <thead>
                    <tr>
                        <th scope="col">CIP</th>
                        <th scope="col">NOMBRE</th>
                        <th scope="col">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(datareg, indexreg) in encargado_permanencia" :key="indexreg">
                        <th scope="row">
                            {{datareg.cip}}
                        </th>
                        <td>
                            {{datareg.nombrecompleto}}
                        </td>
                        <td>
                            <a class="btn btn-danger btn-block" v-on:click="eliminardelparte_permanencia(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="ti-trash" aria-hidden="true"></i> ELIMINAR PERMANENCIA O SERVICIO DE DIA</a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="alert alert-danger" v-show="encargado_permanencia.length == 0">
              <h3> No hay permanencia</h3>
            </div>
          </div>
        </div>
			</div>
      <div class="row" v-show="ver_disponibles == true">
        <div class="box">
          <div class="box-header">
            <h1 class="mb-0 font-weight-500 text-success"> PERSONAL DISPONIBLE</h1>
          </div>
          <div class="box-body">
             <table class="table" id="table_personaldisponible" v-show="personal_diponible.length > 0">
                <thead>
                    <tr>
                        <th scope="col">CIP</th>
                        <th scope="col">NOMBRE</th>
                        <th scope="col">CARGO</th>
                        <th scope="col">HORARIO</th>
                        <th scope="col">SEDE</th>
                        <th scope="col">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(datareg, indexreg) in personal_diponible" :key="indexreg">
                        <th scope="row">
                            {{datareg.cip}}
                        </th>
                        <td>
                            {{datareg.nombrecompleto}}
                        </td>
                        <td>
                            {{datareg.cargo}}
                        </td>
                        <td>
                            <p class="text-info" v-if="datareg.codigo_horario == 44">TELETRABAJO 8:00-17:00</p>
                            <p v-if="datareg.codigo_horario != 44">{{datareg.hora_ini}}/{{datareg.hora_fin}}</p>
                        </td>
                        <td>
                            {{datareg.sede}}
                        </td>
                        <td>
                            <a class="btn btn-info btn-block" v-on:click="asignarpermanencia(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="fa fa-hand-paper-o"></i> ASIGNAR PERMANENCIA </a>
                             <a class="btn btn-secondary btn-block" v-on:click="asignarquepaselista(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="fa fa-hand-paper-o"></i> QUE PASE LISTA </a>
                            <a class="btn btn-primary btn-block" v-on:click="Modal_EditarHorario(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="fa fa-hand-paper-o"></i> EDITAR HORARIO </a>
                            <a class="btn btn-success btn-block" v-on:click="Modal_EditarSede(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="fa fa-hand-paper-o"></i> EDITAR SEDE</a>
                            <a class="btn btn-warning btn-block" v-on:click="Modal_VolverDescuento(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="fa fa-hand-paper-o"></i> CAMBIAR A DESCUENTO </a>
                            <a class="btn btn-danger btn-block" v-on:click="eliminardelparte_disponibles(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="ti-trash" aria-hidden="true"></i> ELIMINAR DEL PARTE</a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="alert alert-danger" v-show="personal_diponible.length == 0">
              <h3> No hay personal de disponible</h3>
            </div>
          </div>
        </div>
			</div>
      <div class="row" v-show="ver_descuentos == true">
        <div class="box">
          <div class="box-header">
            <h1 class="mb-0 font-weight-500 text-danger"> PERSONAL DE DESCUENTO</h1>
          </div>
          <div class="box-body">
            <table class="table" id="table_descuentos" v-show="personal_descuento.length > 0">
                <thead>
                    <tr>
                        <th scope="col">CIP</th>
                        <th scope="col">NOMBRE</th>
                        <th scope="col">DESCUENTO</th>
                        <th scope="col">MOTIVO</th>
                        <th scope="col">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(datareg, indexreg) in personal_descuento" :key="indexreg">
                        <th scope="row">
                            {{datareg.cip}}
                        </th>
                        <td>
                            {{datareg.nombrecompleto}}
                        </td>
                        <td>
                             {{datareg.descuento}}
                        </td>
                        <td>
                            {{datareg.motivo}}
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" v-on:click="Modal_EditarDescuento(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="fa fa-hand-paper-o"></i> EDITAR DESCUENTO </a>
                            <a class="btn btn-warning btn-sm" v-on:click="volver_disponible(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="fa fa-hand-paper-o"></i> VOLVER DISPONIBLE</a>
                            <a class="btn btn-danger btn-sm" v-on:click="eliminardelparte_descuentos(datareg.nombrecompleto,datareg.contexto,indexreg)"><i class="ti-trash" aria-hidden="true"></i> ELIMINAR DEL PARTE</a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="alert alert-danger" v-show="personal_descuento.length == 0">
              <h3> No hay personal de descuento</h3>
            </div>
          </div>
        </div>
			</div>

    <!-- Modal-Editar-Horario -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-editar-horario" tabindex="-1">
      <div class="modal-dialog bg-dark">
        <div class="modal-content ">
          <div class="box-header with-border">
              <h4 class="box-title text-white"><i class="si-note si mr-15"></i>EDITAR HORARIO</h4>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Personal</label>
              <div class="col-sm-8">
                 <span class="form-control" v-text="ediciones.nombre"></span>
              </div>
            </div>
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Seleccione</label>
              <div class="col-sm-8">
                <v-select v-model="ediciones.horario" :options="horarios" :reduce="horarios => horarios" label="detalles" class="style-chooser"></v-select>
              </div>
            </div>
          <br>
          </div>
          <div class="modal-footer">
          <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
          <button v-on:click="EditarHorario()" class="btn btn-rounded btn-primary float-right">Editar Horario</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal-Editar-Sede -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-editar-sede" tabindex="-1">
      <div class="modal-dialog bg-dark">
        <div class="modal-content ">
          <div class="box-header with-border">
              <h4 class="box-title text-white"><i class="si-note si mr-15"></i>EDITAR SEDE</h4>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Personal</label>
              <div class="col-sm-8">
                 <span class="form-control" v-text="ediciones.nombre"></span>
              </div>
            </div>
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Seleccione</label>
              <div class="col-sm-8">
                <v-select v-model="ediciones.sede" :options="sedes" :reduce="sedes => sedes" label="nombre" class="style-chooser"></v-select>
              </div>
            </div>
          <br>
          </div>
          <div class="modal-footer">
          <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
          <button v-on:click="EditarSede()" class="btn btn-rounded btn-primary float-right">Editar Sede</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal-Volver-Descuento -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-volver-descuento" tabindex="-1">
      <div class="modal-dialog bg-dark">
        <div class="modal-content ">
          <div class="box-header with-border">
              <h4 class="box-title text-white"><i class="si-note si mr-15"></i>CAMBIAR A DESCUENTO</h4>
              <p class="text-success"> Solo se cambiara en este parte.</p>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Personal</label>
              <div class="col-sm-8">
                 <span class="form-control" v-text="ediciones.nombre"></span>
              </div>
            </div>
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Seleccione</label>
              <div class="col-sm-8">
                <v-select v-model="ediciones.descuento" :options="tipodescuentos" :reduce="tipodescuentos => tipodescuentos.id" label="descripcion" class="style-chooser"></v-select>
              </div>
            </div>
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Ingrese el motivo</label>
              <div class="col-sm-8">
                 <input class="form-control" type="text" v-model.trim="ediciones.descuento_motivo" >
                 <p class="text-success">Letras ingresadas : <span v-text="ediciones.descuento_motivo.length"></span></p>
                 <p class="text-success">recomendable hasta 12 letras</p>
              </div>
            </div>
          <br>
          </div>
          <div class="modal-footer">
          <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
          <button v-on:click="VolverDescuento()" class="btn btn-rounded btn-primary float-right">Cambiar a Descuentos</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal-editar-Descuento -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-editar-descuento" tabindex="-1">
      <div class="modal-dialog bg-dark">
        <div class="modal-content ">
          <div class="box-header with-border">
              <h4 class="box-title text-white"><i class="si-note si mr-15"></i>CAMBIAR A DESCUENTO</h4>
              <p class="text-success"> Solo se cambiara en este parte.</p>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Personal</label>
              <div class="col-sm-8">
                 <span class="form-control" v-text="ediciones.nombre"></span>
              </div>
            </div>
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Seleccione</label>
              <div class="col-sm-8">
                <v-select v-model="ediciones.descuento_completo" :options="tipodescuentos" :reduce="tipodescuentos => tipodescuentos" label="descripcion" class="style-chooser"></v-select>
              </div>
            </div>
            <div class="form-group row">
              <label for="example-search-input" class="col-sm-4 col-form-label">Ingrese el motivo</label>
              <div class="col-sm-8">
                 <input class="form-control" type="text" v-model.trim="ediciones.descuento_motivo" >
                  <p class="text-success">Letras ingresadas : <span v-text="ediciones.descuento_motivo.length"></span></p>
                 <p class="text-success">recomendable hasta 12 letras</p>
              </div>
            </div>
          <br>
          </div>
          <div class="modal-footer">
          <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
          <button v-on:click="EditarDescuento()" class="btn btn-rounded btn-primary float-right">Cambiar a Descuentos</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import datatables from 'datatables';
export default {
  name : 'secretario_personal_partes_editar',
  data () {
      return{
        ver_encargadolista: false,
        ver_permanencia: false,
        ver_disponibles: false,
        ver_descuentos: false,
        cargando: true,
        habilitar_datatable: {
          ver_encargadolista: 0,
          ver_permanencia: 0,
          ver_disponibles: 0,
          ver_descuentos: 0,
        },
        fecha_recibida: '',
        fecha_latino : '',
        cargos:[],
        horarios:[],
        sedes:[],
        tipodescuentos:[],
        encargado_lista: [],
        encargado_permanencia: [],
        personal_diponible: [],
        personal_descuento:[],
        ediciones:{
          nombre : "",
          index: "",
          cip : "",
          id: 0,
          horario :{},
          sede: {},
          descuento: 0,
          descuento_motivo: "",
          descuento_completo: {},
          codigohorario: 0,
        },
        links:{
          disponibles : 'gestion_personal/personal_disponible',
          personal_descuento : 'gestion_personal/personal_descuentos',
          encargado_pasarlista : 'gestion_personal/personal_lista',
          permanencia : 'gestion_personal/personal_permanencia',
          horarios : 'configuraciones/listar/mis_horarios',
          cargos : 'apiweb/cargos',
          sedes : 'apiweb/sedes',
          descuentos: 'api/tipodescuentos',
          eliminar_disponibles : 'gestion_personal/eliminar_disponibles',
          eliminar_descuentos : 'gestion_personal/eliminar_descuentos',
          eliminar_permanencia : 'gestion_personal/eliminar_permanencia',
          eliminar_pasalista : 'gestion_personal/eliminar_pasalista',
          asignar_permanencia  : 'gestion_personal/asignar_permanencia',
          asignar_pasalista  : 'gestion_personal/asignar_pasalista',
          volver_descuento  : 'gestion_personal/volver_descuento',
          volver_disponible  : 'gestion_personal/volver_disponible',
          cambiar_horario : 'gestion_personal/cambiar_horario',
          cambiar_sede : 'gestion_personal/cambiar_sede',
          ParteDiario : 'ParteDiario/',
        },
        publicPath: document.getElementById("getAsset").src,
        configuracion: {
                headers: {
                    'content-type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
        }
      }
  },
  mounted() {
    this.fecha_recibida = this.$route.params.fecha;
    this.fecha_latino = this.$route.params.fecha;
    this.apiweb_cargos();
    this.apiweb_horarios();
    this.apiweb_sedes();
    this.api_tipodescuentos();
    this.personal_encargadoslista();
    this.personal_disponibles();
    this.personal_descuentos();
    this.personal_permanencia();
    
  },
  methods: {
    accionar_encargado_lista(){
      this.ver_encargadolista= !this.ver_encargadolista;
    },
    accionar_permanencia(){
      this.ver_permanencia= !this.ver_permanencia;
    },
    accionar_disponibles(){
      this.habilitar_datatable.ver_disponibles = this.habilitar_datatable.ver_disponibles + 1;
      if(this.habilitar_datatable.ver_disponibles == 1){
        this.mytable_disponibles();
      }
      this.ver_disponibles= !this.ver_disponibles;
    },
    accionar_descuentos(){
      this.habilitar_datatable.ver_descuentos = this.habilitar_datatable.ver_descuentos + 1;
      if(this.habilitar_datatable.ver_descuentos == 1){
        this.mytable_descuentos();
      }
      this.ver_descuentos= !this.ver_descuentos;
    },
    personal_encargadoslista(){
      let formData = new FormData();
      formData.append('fecha', this.fecha_recibida);
      axios.post(this.publicPath+this.links.encargado_pasarlista,formData,this.configuracion)
        .then(response => {
          this.encargado_lista = response.data.data;
        });
    },
    personal_permanencia(){
      let formData = new FormData();
      formData.append('fecha', this.fecha_recibida);
      axios.post(this.publicPath+this.links.permanencia,formData,this.configuracion)
        .then(response => {
          this.encargado_permanencia = response.data.data;
        });
    },
    personal_disponibles(){
      let formData = new FormData();
      formData.append('fecha', this.fecha_recibida);
      axios.post(this.publicPath+this.links.disponibles,formData,this.configuracion)
        .then(response => {
          this.personal_diponible = response.data.data;
          this.cargando = false;
        });
    },
    personal_descuentos(){
      let formData = new FormData();
      formData.append('fecha', this.fecha_recibida);
      axios.post(this.publicPath+this.links.personal_descuento,formData,this.configuracion)
        .then(response => {
          this.personal_descuento = response.data.data;
        });
    },
    eliminardelparte_disponibles(nombre,contexto,index){
        Vue.swal({
          title: `¿Deseas eliminar del parte a ${nombre}?`,
          text: "Al confirmar, no se podrá revertir!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo eliminar!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            let formData = new FormData();
            formData.append('contexto', window.btoa(contexto));
            axios.post(this.publicPath+this.links.eliminar_disponibles,formData,this.configuracion)
            .then(response => {
              if(response.data.respuesta == true){
                this.personal_diponible.splice(index, 1);
                this.Actualizado_ok();
                this.personal_permanencia();
              }
            }).catch(error => {
					    this.Actualizado_error();
            });;
          }
        });
    },
    eliminardelparte_descuentos(nombre,contexto,index){
      Vue.swal({
          title: `¿Deseas eliminar del parte a ${nombre}?`,
          text: "Al confirmar, no se podrá revertir!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo eliminar',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            let formData = new FormData();
            formData.append('contexto', window.btoa(contexto));
            axios.post(this.publicPath+this.links.eliminar_descuentos,formData,this.configuracion)
            .then(response => {
              if(response.data.respuesta == true){
                this.personal_descuento.splice(index, 1);
                this.Actualizado_ok();
              }
            }).catch(error => {
					    this.Actualizado_error();
            });;
          }
        });
    },
    eliminardelparte_permanencia(nombre,contexto,index){
         Vue.swal({
          title: `Eliminar como permanencia a ${nombre}?`,
          text: "Al confirmar, todavia se podra revertir",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo asignar!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            let formData = new FormData();
            formData.append('contexto', window.btoa(contexto));
            axios.post(this.publicPath+this.links.eliminar_permanencia,formData,this.configuracion)
            .then(response => {
              if(response.data.respuesta == true){
                this.encargado_permanencia.splice(index, 1);
                this.Actualizado_ok();
              }
            }).catch(error => {
					    this.Actualizado_error();
            });;
          }
        });
    },
    eliminardelparte_pasalista(nombre,contexto,index){
         Vue.swal({
          title: `Eliminar a ${nombre} como encargado de pasar lista?`,
          text: "Al confirmar, todavia se podra revertir",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo eliminar!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            let formData = new FormData();
            formData.append('contexto', window.btoa(contexto));
            axios.post(this.publicPath+this.links.eliminar_pasalista,formData,this.configuracion)
            .then(response => {
              if(response.data.respuesta == true){
                this.encargado_lista.splice(index, 1);
                this.Actualizado_ok();
              }
            }).catch(error => {
					    this.Actualizado_error();
            });;
          }
        });
    },
    asignarquepaselista(nombre,contexto,index){
         Vue.swal({
          title: `¿Asignar que pase lista a ${nombre}?`,
          text: "Al confirmar, todavia se podra revertir",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo asignar!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            let formData = new FormData();
            formData.append('contexto', window.btoa(contexto));
            axios.post(this.publicPath+this.links.asignar_pasalista,formData,this.configuracion)
            .then(response => {
              if(response.data.respuesta == true){
                this.personal_encargadoslista();
                this.Actualizado_ok();
              }
            }).catch(error => {
					    this.Actualizado_error();
            });;
          }
        });
    },
    asignarpermanencia(nombre,contexto,index){
         Vue.swal({
          title: `¿Asignar como permanencia a ${nombre}?`,
          text: "Al confirmar, todavia se podra revertir",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo asignar!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            let formData = new FormData();
            formData.append('contexto', window.btoa(contexto));
            axios.post(this.publicPath+this.links.asignar_permanencia,formData,this.configuracion)
            .then(response => {
              if(response.data.respuesta == true){
                this.personal_permanencia();
                // this.encargado_permanencia.splice(index, 1);
                this.Actualizado_ok();
              }
            }).catch(error => {
					    this.Actualizado_error();
            });;
          }
        });
    },
    Modal_EditarHorario(nombre,contexto,indice){
       this.ediciones.nombre = nombre;
       this.ediciones.id = window.btoa(contexto);
       this.ediciones.index = indice;
      $('#modal-editar-horario').modal('show');
    },
    Modal_EditarSede(nombre,contexto,indice){
      this.ediciones.nombre = nombre;
      this.ediciones.id = window.btoa(contexto);
      this.ediciones.index = indice;
      $('#modal-editar-sede').modal('show');
    },
    Modal_VolverDescuento(nombre,contexto,indice){
      this.ediciones.nombre = nombre;
      this.ediciones.id = window.btoa(contexto);
      this.ediciones.index = indice;
      $('#modal-volver-descuento').modal('show');
    },
    Modal_EditarDescuento(nombre,contexto,indice){
      this.ediciones.nombre = nombre;
      this.ediciones.id = window.btoa(contexto);
      this.ediciones.index = indice;
      $('#modal-editar-descuento').modal('show');
    },
    EditarHorario(){
      if(this.ediciones.horario == null || this.ediciones.horario == {} || this.ediciones.horario == ""){
        return this.Actualizado_error();
      }else{
        let formData = new FormData();
        formData.append('contexto', this.ediciones.id);
        formData.append('codigocambio', this.ediciones.horario.id);
        formData.append('ini', this.ediciones.horario.entrada);
        formData.append('fin', this.ediciones.horario.salida);
        axios.post(this.publicPath+this.links.cambiar_horario,formData,this.configuracion)
          .then(response => {
              this.personal_diponible[this.ediciones.index].hora_ini = this.ediciones.horario.entrada;
              this.personal_diponible[this.ediciones.index].hora_fin = this.ediciones.horario.salida;
              this.personal_diponible[this.ediciones.index].codigo_horario = this.ediciones.horario.id;
              this.ediciones.codigohorario = 0;
              $('#modal-editar-horario').modal('hide');
              this.limiar_ediciones();
              this.Actualizado_ok();
          });
      }
      
    },
    EditarSede(){
      let formData = new FormData();
      formData.append('contexto', this.ediciones.id);
      formData.append('codigocambio', this.ediciones.sede.extracto);
      axios.post(this.publicPath+this.links.cambiar_sede,formData,this.configuracion)
        .then(response => {
            this.personal_diponible[this.ediciones.index].sede = this.ediciones.sede.nombre;
            $('#modal-editar-sede').modal('hide');
            this.limiar_ediciones();
            this.Actualizado_ok();
        });
      
    },
    EditarDescuento(){
      if(this.ediciones.descuento_completo == null || this.ediciones.descuento_completo =='' ){
          return this.Actualizado_nohay();
        }
      let formData = new FormData();
      formData.append('contexto', this.ediciones.id);
      formData.append('descuento', this.ediciones.descuento_completo.id);
      formData.append('motivo', this.ediciones.descuento_motivo);
      axios.post(this.publicPath+this.links.volver_descuento,formData,this.configuracion)
        .then(response => {
            this.personal_descuento[this.ediciones.index].motivo = this.ediciones.descuento_motivo;
            this.personal_descuento[this.ediciones.index].descuento = this.ediciones.descuento_completo.descripcion;
            $('#modal-editar-descuento').modal('hide');
            this.limiar_ediciones();
            this.Actualizado_ok();
        });
    },
    Actualizado_nohay(){
        Vue.swal({
          icon: 'info',
          title: 'Complete los campos...',
          text: 'Recuerda seleccionar y llenar todos los datos solicitados!',
          footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
        });
      },
    VolverDescuento(){
      if(this.ediciones.descuento == null || this.ediciones.descuento =='' || this.ediciones.descuento==0 || this.ediciones.descuento_motivo.length > 12){
          return this.Actualizado_nohay();
        }
      let formData = new FormData();
      formData.append('contexto', this.ediciones.id);
      formData.append('descuento', this.ediciones.descuento);
      formData.append('motivo', this.ediciones.descuento_motivo);
      axios.post(this.publicPath+this.links.volver_descuento,formData,this.configuracion)
        .then(response => {
            this.personal_diponible.splice(this.ediciones.index, 1);
            $('#modal-volver-descuento').modal('hide');
            this.personal_descuentos();
            this.limiar_ediciones();
            this.Actualizado_ok();
        });
      
    },
    volver_disponible(nombre,contexto,indice){
        Vue.swal({
          title: `¿Cambiar como disponible en el parte a ${nombre} ?`,
          text: "Al confirmar, todavia se podra revertir",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Si, deseo cambiar!',
          cancelButtonText: 'Cancelar',
        }).then((result) => {
          if (result.value) {
            this.cargando = true;
            let formData = new FormData();
            formData.append('contexto', window.btoa(contexto));
            axios.post(this.publicPath+this.links.volver_disponible,formData,this.configuracion)
              .then(response => {
                  this.personal_descuento.splice(indice, 1);
                  this.Actualizado_ok();
                  this.personal_disponibles();
            }).catch(error => {
					    this.Actualizado_error();
            });
          }
        });
    },
    apiweb_cargos(){
        axios.post(`${this.publicPath+this.links.cargos}`)
            .then(response => {
               this.cargos = response.data.data;
            });
    },
    apiweb_sedes(){
        axios.post(`${this.publicPath+this.links.sedes}`)
            .then(response => {
               this.sedes = response.data.data;
            });
    },
    apiweb_horarios(){
        axios.post(`${this.publicPath+this.links.horarios}`)
            .then(response => {
               this.horarios = response.data.data;
            });
    },
    api_tipodescuentos(){
        axios.get(`${this.publicPath+this.links.descuentos}`)
            .then(response => {
               this.tipodescuentos = response.data.data;
               this.tipodescuentos.splice(12, 1);
            });
    },
    mytable_disponibles(){
            $(document).ready( function () {
                $('#table_personaldisponible').DataTable({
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
    mytable_descuentos(){
        $(document).ready( function () {
            $('#table_descuentos').DataTable({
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
    limiar_ediciones(){
      this.ediciones= {
          nombre : "",
          index: "",
          cip : "",
          id: 0,
          horario :{},
          sede: {},
          descuento: 0,
          descuento_motivo: "",
          descuento_completo: {}
        };
    },
    descargar(){
        let ruta = this.publicPath+this.links.ParteDiario+this.fecha_recibida;
        // window.open(ruta, '_blank');
        // window.open(ruta, 'Download');  
        window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
        window.focus();
    }
    
  }
}
</script>

<style>

</style>