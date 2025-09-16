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
              <h2 class="text-center title" v-text="$route.params.local">Work with us</h2>
              <h4 class="text-center description">Sobre el hecho.</h4>
              <form class="contact-form">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp; 
                      <label class="bmd-label-floating">Tipo de reporte</label>
                      <v-select v-model="registronuevo.tiporeporte" :options="lista_motivos" :reduce="lista_motivos => lista_motivos.id" label="descripcion" class="form-control" @input="cambiar_tipo_reporte"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Selecciona trascendencia</label>
                      <v-select v-model="registronuevo.trascendencia" :options="nivel_transcendencia" :reduce="nivel_transcendencia => nivel_transcendencia.id" label="descripcion" class="form-control"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6" v-if="registronuevo.tiporeporte == 1">
                    <div class="form-group bmd-form-group">
                      * 
                      <label class="bmd-label-floating">Selecciona Motivo</label>
                      <v-select v-model="registronuevo.motivo" :options="lista_detalle_motivos1" :reduce="lista_detalle_motivos1 => lista_detalle_motivos1.id" label="descripcion" class="form-control"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6" v-if="registronuevo.tiporeporte == 2">
                    <div class="form-group bmd-form-group">
                      * 
                      <label class="bmd-label-floating">Selecciona Motivo</label>
                      <v-select v-model="registronuevo.motivo" :options="lista_detalle_motivos2" :reduce="lista_detalle_motivos2 => lista_detalle_motivos2.id" label="descripcion" class="form-control"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6" v-if="registronuevo.tiporeporte == 3">
                    <div class="form-group bmd-form-group">
                      * 
                      <label class="bmd-label-floating">Selecciona Motivo</label>
                      <v-select v-model="registronuevo.motivo" :options="lista_detalle_motivos3" :reduce="lista_detalle_motivos3 => lista_detalle_motivos3.id" label="descripcion" class="form-control"></v-select>
                    </div>
                  </div>
                  
                </div>
                <div class="form-group bmd-form-group">
                  *
                  <label for="exampleMessage" class="bmd-label-floating">Selecciona comisaria</label>
                  <v-select v-model="registronuevo.comisaria" :options="lista_comisarias" :reduce="lista_comisarias => lista_comisarias.id" label="descripcion" class="form-control"></v-select>
                </div>
                
              </form>
              <button @click="uno = !uno" v-if="registronuevo.tiporeporte == 1" type="button" class="btn" data-toggle="popover" data-placement="left" title="" data-content="Here will be some very useful information about his popover. Here will be some very useful information about his popover." data-container="body" data-original-title="Popover on left"><i class="material-icons">add</i>&nbsp;&nbsp; Agregar personas intervenidas</button>
              <form class="contact-form" v-if="uno">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Selecciona la situación</label>
                      <v-select v-model="detalles_persona.situacion" :options="tipo_situacion" :reduce="tipo_situacion => tipo_situacion.id" label="descripcion" class="form-control" @input="cambiar_tipo_situacion"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Selecciona el documento</label>
                       <v-select v-model="detalles_persona.tipodocuemnto" :options="tipo_documento" :reduce="tipo_documento => tipo_documento.id" label="descripcion" class="form-control" @input="cambiar_tipo_documento"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Ingrese el documento</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.documento">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Nombre</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.nombre">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Apellido Paterno</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.paterno">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Materno</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.materno">
                    </div>
                  </div>
                  <div class="col-md-6" v-if="detalles_persona.tipodocuemnto != 1">  
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Pais</label>
                       <v-select v-model="detalles_persona.pais" :options="lista_paises" :reduce="lista_paises => lista_paises.id" label="descripcion" class="form-control"></v-select>
                    </div>
                  </div>
                  <button v-if="registronuevo.tiporeporte == 1" v-on:click="almacenar_intervenidos" type="button" class="btn" data-toggle="popover" data-placement="left" title="" data-content="Here will be some very useful information about his popover. Here will be some very useful information about his popover." data-container="body" data-original-title="Popover on left"><i class="material-icons">add</i>&nbsp;&nbsp; Agregar al registro</button>
                </div>
                
                
              </form>
              <div class="form-group bmd-form-group" v-if="internevidos.length > 0">
                  <div class="col-md-12">
                    <h3><small>Personas Intervenidas</small></h3>
                    <!-- Tabs with icons on Card -->
                    <div class="card card-nav-tabs" v-for="(item,index) in internevidos" :key="index">
                      <div class="card-header card-header-primary">
                        <!-- colors: "header-primary", "header-info", "header-success", "header-warning", "header-danger" -->
                        <div class="nav-tabs-navigation">
                          <div class="nav-tabs-wrapper">
                            <ul class="nav nav-tabs" data-tabs="tabs">
                              <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab">
                                  <i class="material-icons">face</i>
                                  * Documento : {{item.documento}}
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="card-body ">
                        <div class="tab-content text-center">
                          <div class="tab-pane active" id="profile">
                            <p>* Nombre : {{item.paterno}} {{item.materno}} {{item.nombre}} </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- End Tabs with icons on Card -->
                  </div>
              </div>
              <h4 class="text-center description" v-if="registronuevo.tiporeporte == 2">Agregar Cantidad de personas.</h4>
              <form class="contact-form" v-if="registronuevo.tiporeporte == 2">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Agregar cantidad de personas</label>
                      <input type="number" class="form-control" v-model.number="registronuevo.cantidadpersonas">
                    </div>
                  </div>
                </div>
              </form>
              <button @click="tres = !tres" v-if="registronuevo.tiporeporte == 3" type="button" class="btn" data-toggle="popover" data-placement="left" title="" data-content="Here will be some very useful information about his popover. Here will be some very useful information about his popover." data-container="body" data-original-title="Popover on left"><i class="material-icons">add</i>&nbsp;&nbsp; Agregar Autoridades</button>
              <form class="contact-form" v-if="tres">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Selecciona el cargo</label>
                      <v-select v-model="detalles_persona.cargo" :options="lista_cargos" :reduce="lista_cargos => lista_cargos.id" label="descripcion" class="form-control" @input="cambiar_tipo_cargo"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Selecciona el documento</label>
                       <v-select v-model="detalles_persona.tipodocuemnto" :options="tipo_documento" :reduce="tipo_documento => tipo_documento.id" label="descripcion" class="form-control" @input="cambiar_tipo_documento"></v-select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Ingrese el documento</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.documento">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Nombre</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.nombre">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Apellido Paterno</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.paterno">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Materno</label>
                      <input type="text" class="form-control" v-model.trim="detalles_persona.materno">
                    </div>
                  </div>
                  <div class="col-md-6" v-if="detalles_persona.tipodocuemnto != 1">  
                    <div class="form-group bmd-form-group">
                      *&nbsp;&nbsp;
                      <label class="bmd-label-floating">Pais</label>
                       <v-select v-model="detalles_persona.pais" :options="lista_paises" :reduce="lista_paises => lista_paises.id" label="descripcion" class="form-control"></v-select>
                    </div>
                  </div>
                  <button v-if="registronuevo.tiporeporte == 3" v-on:click="almacenar_autoridades" type="button" class="btn" data-toggle="popover" data-placement="left" title="" data-content="Here will be some very useful information about his popover. Here will be some very useful information about his popover." data-container="body" data-original-title="Popover on left"><i class="material-icons">add</i>&nbsp;&nbsp; Agregar al registro</button>
                </div>
                
                
              </form>
              <div class="form-group bmd-form-group" v-if="autoridades.length > 0">
                  <div class="col-md-12">
                    <h3><small>Autoridades</small></h3>
                    <!-- Tabs with icons on Card -->
                    <div class="card card-nav-tabs" v-for="(item,index) in autoridades" :key="index">
                      <div class="card-header card-header-primary">
                        <!-- colors: "header-primary", "header-info", "header-success", "header-warning", "header-danger" -->
                        <div class="nav-tabs-navigation">
                          <div class="nav-tabs-wrapper">
                            <ul class="nav nav-tabs" data-tabs="tabs">
                              <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab">
                                  <i class="material-icons">face</i>
                                  * Documento : {{item.documento}}
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="card-body ">
                        <div class="tab-content text-center">
                          <div class="tab-pane active" id="profile">
                            <p>* Nombre : {{item.paterno}} {{item.materno}} {{item.nombre}} </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- End Tabs with icons on Card -->
                  </div>
              </div>
              <h4 class="text-center description" v-if="registronuevo.tiporeporte != null">Fecha, Hora y Resumen.</h4>
              <form class="contact-form" v-if="registronuevo.tiporeporte != null">
                <div class="row">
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
                </div>
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label for="exampleMessage" class="bmd-label-floating">Resumen {{ registronuevo.resumen.length }} / 1000</label> 
                  <textarea type="text" class="form-control" rows="4" id="exampleMessage" v-model="registronuevo.resumen"></textarea>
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
import {functions} from "../../functions.js";
export default {
    name : 'registro',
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
        registronuevo:{
          tiporeporte: null,
          motivo: null,
          trascendencia: null,
          comisaria: null,
          cantidadpersonas: 0,
          fecha: null,
          hora: null,
          resumen: "",
          latitude: null,
          longitud: null
        },
        detalles_persona: {
            situacion: null,
            cargo: null,
            tipodocuemnto: null,
            documento: null,
            nombre: null,
            paterno: null,
            materno: null,
            pais: null,
        },
        internevidos: [],
        autoridades: [],
        links: {
            getcomisarias: 'getcomisarias',
            getpaises: 'getpaises',
            newhecho: 'newhecho',
        },
        lista_comisarias: [],
        lista_paises: [],
        lista_cargos: [
            {"id" : "1" , "descripcion" : "FUNCIONARIO"},
            {"id" : "2" , "descripcion" : "REPRESENTANTE OEA"},
            {"id" : "3" , "descripcion" : "AUTORIDAD PRESIDENCIAL"},
            {"id" : "4" , "descripcion" : "AUTORIDAD REGIONAL"},
            {"id" : "5" , "descripcion" : "AUTORIDAD DISTRITAL"},
            {"id" : "6" , "descripcion" : "CANDIDATO A LA PRESIDENCIA"},
            {"id" : "7" , "descripcion" : "CONGRESISTA"},
            {"id" : "8" , "descripcion" : "OTROS"},
            {"id" : "9" , "descripcion" : "ORGANOS ELECTORALES"},
        ],
         tipo_documento: [
            {"id" : "1" , "descripcion" : "DNI"},
            {"id" : "2" , "descripcion" : "CARNET EXTRANJERIA"},
            {"id" : "3" , "descripcion" : "OTROS"},
        ],
        nivel_transcendencia: [
            {"id" : "1" , "descripcion" : "ALTO"},
            {"id" : "2" , "descripcion" : "MEDIO"},
            {"id" : "3" , "descripcion" : "BAJO"},
        ],
        tipo_situacion: [
            {"id" : "1" , "descripcion" : "DETENIDO"},
            {"id" : "2" , "descripcion" : "RETENIDO"},
            {"id" : "3" , "descripcion" : "INTERVENIDO"},
        ],
        lista_motivos: [
            {"id" : "1" , "descripcion" : "INTERVENCION"},
            {"id" : "2" , "descripcion" : "HECHO NOVEDAD"},
            {"id" : "3" , "descripcion" : "FUNCIONARIO - AUTORIDA - OEA - CANDIDATO"},
        ],
        lista_detalle_motivos1: [
            {"id" : "1" , "descripcion" : "TERRORISMO"},
            {"id" : "2" , "descripcion" : "TID"},
            {"id" : "3" , "descripcion" : "SUPLANTACION"},
            {"id" : "4" , "descripcion" : "ESTADO DE EBRIEDAD"},
            {"id" : "5" , "descripcion" : "TENENCIA ILEGAL DE ARMAS"},
            {"id" : "6" , "descripcion" : "REQUISITORIA"},
        ],
        lista_detalle_motivos2: [
            {"id" : "7" , "descripcion" : "ALTERACION ORDEN PUBLICO"},
            {"id" : "8" , "descripcion" : "PROPAGANDA ELECTORAL"},
            {"id" : "9" , "descripcion" : "TRASLADO DE MATERIAL ELECTORAL"},
            {"id" : "10" , "descripcion" : "INSTALACION DE SERVICIO PNP Y FFAA"},
            {"id" : "11" , "descripcion" : "INSTALACION DE LOCAL"},
            {"id" : "12" , "descripcion" : "CIERRE DE LOCAL"},
            {"id" : "13" , "descripcion" : "AGLOMERACION DE ELECTORES"},
            {"id" : "14" , "descripcion" : "VULNERABILIDAD DE LOCAL DE VOTACION"},
        ],
        lista_detalle_motivos3: [
            {"id" : "15" , "descripcion" : "FUNCIONARIOS DE ORGANISMOS ELECTORALES"},
            {"id" : "16" , "descripcion" : "VOTACION DE AUTORIDADES DE ESTADO"},
            {"id" : "17" , "descripcion" : "CANDIDATO PRESIDENCIAL"},
            {"id" : "18" , "descripcion" : "EX CANDIDATO PRESIDENCIAL"},
            {"id" : "19" , "descripcion" : "REPRESENTANTE DE LA OEA"},
            {"id" : "20" , "descripcion" : "CONGRESISTA"},
        ],
        uno: false,
        dos: false,
        tres: false,
      }
    },
    mounted(){
      console.log(this.$route.params);
      this.getcomisarias();
      this.getpaises();
      this.geolocate();
    },
    methods:{
      registrar_hecho(){
        if (navigator.geolocation) navigator.geolocation.getCurrentPosition(position => {
            //Si es aceptada guardamos lo latitud y longitud
            this.registronuevo.latitude = position.coords.latitude;
            this.registronuevo.longitud = position.coords.longitude;
        }, function(error) {
            //Si es rechazada enviamos de error por consola
            console.error('Ubicación no activada');
             Vue.swal({
                icon: 'error',
                title: 'Tienes que activar tu ubicación',
                text: 'Activa tu ubicación y dale permiso a tu navegador!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
            //return this.faltaubicacoin();
        });

       

        if(this.registronuevo.latitude == null || this.registronuevo.longitud == null){
          return this.nogeo();
        }
        if(this.registronuevo.fecha == null || this.registronuevo.hora == null){
          return this.nofechahora();
        }
        if(this.registronuevo.trascendencia == null || this.registronuevo.trascendencia == ''){
          return this.notrascendencia();
        }
        if(this.registronuevo.motivo == null || this.registronuevo.motivo == ''){
          return this.completa_form();
        }
        if(this.registronuevo.comisaria == null || this.registronuevo.comisaria == ''){
          return this.completa_form();
        }
        if(this.registronuevo.resumen.length == null || this.registronuevo.resumen.length == ''){
          return this.completa_form();
        }
        this.cargando = true;
        let formData = new FormData();
        formData.append('codigo', this.$route.params.codigo);
        formData.append('motivo', this.registronuevo.tiporeporte);
        formData.append('motivodetalle', this.registronuevo.motivo);
        formData.append('trascendencia', this.registronuevo.trascendencia);
        formData.append('comisaria', this.registronuevo.comisaria);
        formData.append('cantidadpersonas', this.registronuevo.cantidadpersonas);
        formData.append('fecha', this.registronuevo.fecha);
        formData.append('hora', this.registronuevo.hora);
        formData.append('resumen', this.registronuevo.resumen);
        formData.append('latitude', this.registronuevo.latitude);
        formData.append('longitud', this.registronuevo.longitud);
        formData.append('totalinternevidos', this.internevidos.length);
        formData.append('totalautoridades', this.autoridades.length);
        
        for (let i = 0; i < this.internevidos.length; i++) {
          formData.append(`situacion_[${i}]`, this.internevidos[i].situacion);
          formData.append(`cargo_[${i}]`, this.internevidos[i].cargo);
          formData.append(`tipodocuemnto_[${i}]`, this.internevidos[i].tipodocuemnto);
          formData.append(`documento_[${i}]`, this.internevidos[i].documento);
          formData.append(`nombre_[${i}]`, this.internevidos[i].nombre);
          formData.append(`paterno_[${i}]`, this.internevidos[i].paterno);
          formData.append(`materno_[${i}]`, this.internevidos[i].materno);
          formData.append(`pais_[${i}]`, this.internevidos[i].pais);
        }
        for (let i = 0; i < this.autoridades.length; i++) {
          formData.append(`cargo_[${i}]`, this.autoridades[i].cargo);
          formData.append(`tipodocuemnto_[${i}]`, this.autoridades[i].tipodocuemnto);
          formData.append(`documento_[${i}]`, this.autoridades[i].documento);
          formData.append(`nombre_[${i}]`, this.autoridades[i].nombre);
          formData.append(`paterno_[${i}]`, this.autoridades[i].paterno);
          formData.append(`materno_[${i}]`, this.autoridades[i].materno);
          formData.append(`pais_[${i}]`, this.autoridades[i].pais);
        }
        axios.post(this.publicPath+this.links.newhecho,formData,this.configuracion)
          .then(response => {
            if(response.data.data){
              this.registronuevo.tiporeporte = null;
              //this.cambiar_tipo_reporte();
              
              this.$router.push({
                name: 'historial',
                params: { codigo: this.$route.params.codigo,local: this.$route.params.local }
              });
              
            }else{
              this.Algo_Salio_mal();
            }
          }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
             this.cargando = false;
          });
      },
      almacenar_intervenidos(){
         if(this.detalles_persona.situacion == null || this.detalles_persona.situacion == '' ||
          this.detalles_persona.tipodocuemnto == null || this.detalles_persona.tipodocuemnto == '' ||
          this.detalles_persona.documento == null || this.detalles_persona.documento == '' ||
          this.detalles_persona.nombre == null || this.detalles_persona.nombre == '' ||
          this.detalles_persona.paterno == null || this.detalles_persona.paterno == '' ||
          this.detalles_persona.materno == null || this.detalles_persona.materno == '' ||
          this.detalles_persona.pais == null || this.detalles_persona.pais == '' 
        ){
          return this.completa_form_persona();
        }

        this.internevidos.push({
            situacion: this.detalles_persona.situacion,
            cargo: null,
            tipodocuemnto: this.detalles_persona.tipodocuemnto,
            documento: this.detalles_persona.documento,
            nombre: this.detalles_persona.nombre,
            paterno: this.detalles_persona.paterno,
            materno: this.detalles_persona.materno,
            pais: this.detalles_persona.pais,
          });
          this.cambiar_tipo_situacion();
          this.uno = false;
      },
      almacenar_autoridades(){
        if(
          this.detalles_persona.cargo == null || this.detalles_persona.cargo == '' ||
          this.detalles_persona.tipodocuemnto == null || this.detalles_persona.tipodocuemnto == '' ||
          this.detalles_persona.documento == null || this.detalles_persona.documento == '' ||
          this.detalles_persona.nombre == null || this.detalles_persona.nombre == '' ||
          this.detalles_persona.paterno == null || this.detalles_persona.paterno == '' ||
          this.detalles_persona.materno == null || this.detalles_persona.materno == '' ||
          this.detalles_persona.pais == null || this.detalles_persona.pais == '' 
          ){
            return this.completa_form_persona();
          }
         this.autoridades.push({
            situacion: this.detalles_persona.situacion,
            cargo: this.detalles_persona.cargo,
            tipodocuemnto: this.detalles_persona.tipodocuemnto,
            documento: this.detalles_persona.documento,
            nombre: this.detalles_persona.nombre,
            paterno: this.detalles_persona.paterno,
            materno: this.detalles_persona.materno,
            pais: this.detalles_persona.pais,
          });
          this.cambiar_tipo_cargo();
          this.tres = false;
      },
      cambiar_tipo_reporte(){
        this.registronuevo.motivo = null;
        this.registronuevo.cantidadpersonas = 0;
        this.registronuevo.comisaria = null;
        this.registronuevo.resumen = "";
        this.internevidos = [];
        this.autoridades = [];
        this.uno = false;
        this.dos = false;
        this.tres = false;
      },
      cambiar_tipo_situacion(){
        this.detalles_persona.cargo = null;
        this.detalles_persona.tipodocuemnto = null;
        this.detalles_persona.documento = null;
        this.detalles_persona.nombre = null;
        this.detalles_persona.paterno = null;
        this.detalles_persona.materno = null;
        this.detalles_persona.pais = null;
      },
      cambiar_tipo_cargo(){
          this.detalles_persona.situacion = null;
          this.detalles_persona.tipodocuemnto = null;
          this.detalles_persona.documento = null;
          this.detalles_persona.nombre = null;
          this.detalles_persona.paterno = null;
          this.detalles_persona.materno = null;
          this.detalles_persona.pais = null;
      },
      cambiar_tipo_documento(){
        if(this.detalles_persona.tipodocuemnto == 1){
          this.detalles_persona.pais = 24;
        }else{
          this.detalles_persona.pais = null;
        }
      },
      mis_registros(){
            let ruta = this.publicPath+this.links.mis_registros;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
      },
      mis_colegios(){
            let ruta = this.publicPath+this.links.mis_colegios;
            window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=600px,height=450px,top=0,left=0');
            window.focus();
      },
      getcomisarias(){
        let formData = new FormData();
        formData.append('codigo', this.$route.params.codigo);
        axios.post(this.publicPath+this.links.getcomisarias,formData,this.configuracion)
          .then(response => {
            this.lista_comisarias = response.data.data;
          }).catch(err => {    
				      functions.alertas_error(err);
          });
      },
      getpaises(){
        axios.post(this.publicPath+this.links.getpaises)
          .then(response => {
            this.lista_paises = response.data.data;
          }).catch(err => {    
				      functions.alertas_error(err);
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
      nofechahora(){
          Vue.swal({
              icon: 'info',
              title: 'No tienes fecha y hora',
              text: 'Ingresa una fecha y hora!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      notrascendencia(){
          Vue.swal({
              icon: 'info',
              title: 'No hay trascendencia',
              text: 'selecciona una trascendencia!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      completa_form_persona(){
          Vue.swal({
              icon: 'info',
              title: 'completa el formulario',
              text: 'completa el formulario de personas antes de registrar!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      completa_form(){
          Vue.swal({
              icon: 'info',
              title: 'completa el formulario',
              text: 'completa el formulario antes de registrar!',
              footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
          });
      },
      geolocate() {
        if ("geolocation" in navigator){ 

        }else{
            
        }
        navigator.geolocation.getCurrentPosition(position => {
          this.registronuevo.latitude = position.coords.latitude;
          this.registronuevo.longitud = position.coords.longitude;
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

 input[type="time"]::-webkit-calendar-picker-indicator {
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