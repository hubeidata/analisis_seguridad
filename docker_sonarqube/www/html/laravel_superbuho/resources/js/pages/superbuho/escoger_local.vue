<template>
 <div>
    <div class="title">
      <h2>Escoge tu local o punto critico para reportar</h2>
    </div>
    <h4 class="text-center description">Sobre la ubicación.</h4>
    <form class="contact-form">
      <div class="row">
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
        <div class="col-md-6">
          <div class="form-group bmd-form-group text-center">
               <button type="button" v-on:click="buscar_punto" class="btn btn-rose btn-upgrade btn-lg"><i class="material-icons">edit_location_alt</i> Buscar Punto Critico</button>
          </div>
        </div>
      </div>
    </form>
    <div class="row" v-show="cargando">
      <div class="col-md-4"></div>
      <div class="col-md-4">
        <img :src="`${publicPath}assets/img/celular.gif`" class="img-raised rounded-circle img-fluid">
      </div>
      <div class="col-md-4"></div>
    </div>
    <table class="table" id="mipersonal_table" v-show="colegios.length > 0">
      <thead>
        <tr>
          <th scope="col">Nombre del punto</th>
          <th scope="col">Ubicacion</th>
          <th scope="col">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(item,index) in colegios" :key="index">
          <th scope="row" v-text="item.descripcion"></th>
          <td>Direc: {{ item.direccion_local }}</td>
          <td>
            <button type="button" v-on:click="registrar(item.contexto,item.descripcion)" class="badge badge-pill badge-primary"><i class="material-icons">edit</i> Registrar</button>
            <button type="button" v-on:click="historial(item.contexto,item.descripcion)" class="badge badge-pill badge-success"><i class="material-icons">menu_book</i> Historial</button>
          </td>
        </tr>
      </tbody>
    </table>
    <div v-show="alert" class="alert alert-danger">
      <div class="container">
        <div class="alert-icon">
          <i class="material-icons">error_outline</i>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true"><i class="material-icons">clear</i></span>
        </button>
        <b>Algo salio mal:</b> No tienes habilitado ningún colegio, consulta con tu jefe de zona ....
      </div>
    </div>
 </div>
</template>

<script>
import datatables from 'datatables';
import {functions} from "../../functions.js";
export default {
    name : 'escoger_local',
    data () {
      return{
        registronuevo: {
          departamento: 0,
          provincia: '',
          distrito: '',
        },
        departamento: [],
        provincia: [],
        distrito: [],
        locales_existentes: [],
        alert: false,
        cargando: false,
        cargartabla: 0,
        publicPath: document.getElementById("getAsset").href,
        configuracion: {
            headers: {
                'content-type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        },
        colegios: [],
        links: {
            colegios: 'get_colegios',
            getdepartamento: 'getdepartamento',
            getprovincia: 'getprovincia',
            getdistrito: 'getdistrito',
            getpuntoscriticos: 'getpuntoscriticos',
        }
      }
    },
    mounted(){
      this.get_departamentos();
    },
    methods:{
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
      buscar_punto(){
        this.cargando = true;
        let formData = new FormData();
        formData.append('departamento', this.registronuevo.departamento);
        formData.append('provincia', this.registronuevo.provincia);
        formData.append('distrito', this.registronuevo.distrito);
          axios.post(this.publicPath+this.links.getpuntoscriticos,formData,this.configuracion)
          .then(response => {
              this.colegios = response.data.data;
              if(this.colegios.length == 0){
                console.log(this.colegios);
                this.Noencontrado();
                this.alert = true;
              }else if(this.colegios.length > 0){
                  if(this.cargartabla != 1){
                      this.cargartabla = 1;
                      this.mipersonal_table();
                  }
              }
          }).catch(err => {    
				      functions.alertas_error(err);
          }).finally(() => {
              console.log("distritos cargados");
              this.cargando = false;
          });
      },
      get_colegios(){
        /*
          axios.post(this.publicPath+this.links.colegios)
          .then(response => {
            
              this.colegios = response.data.data;
              if(this.colegios.length == 0){
                console.log(this.colegios);
                this.Noencontrado();
                this.alert = true;
              }else if(this.colegios.length > 0){
                  if(this.cargartabla != 1){
                      this.cargartabla = 1;
                      this.mipersonal_table();
                  }
              }
              //this.mostrar();
          }).catch(error => {
              console.log(error);
              //this.Noencontrado();
              //this.alert = true;
          }).finally(() => {
              this.cargando = false;
          });
          */
      },
      registrar(contexto,nombre){
        if (navigator.geolocation) navigator.geolocation.getCurrentPosition(() => {
            //Si es aceptada guardamos lo latitud y longitud
            let codigo = btoa(contexto);
            let local = nombre;
            this.$router.push({
              name: 'registro',
              params: { codigo: codigo,local: local }
            });
        }, function(error) {
            //Si es rechazada enviamos de error por consola
            console.error('Ubicación no activada');
             this.$swal({
                icon: 'error',
                title: 'Tienes que activar tu ubicación',
                text: 'Activa tu ubicación y dale permiso a tu navegador!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
            //return this.faltaubicacoin();
        });

       
        
      },
      historial(contexto,nombre){
        if ("geolocation" in navigator){ 
        }else{
            return this.faltaubicacoin();
        }
        let codigo = btoa(contexto);
        let local = nombre;
        this.$router.push({
          name: 'historial',
          params: { codigo: codigo,local: local }
        });
      },
      mipersonal_table(){
            $(document).ready( function () {
                $('#mipersonal_table').DataTable({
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
      Noencontrado(){
           this.$swal({
                icon: 'error',
                title: 'No encontrado',
                text: 'No hay ninguna coincidencia con la base de datos!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
      },
      faltaubicacoin(){
            this.$swal({
                icon: 'error',
                title: 'Tienes que activar tu ubicación',
                text: 'Activa tu ubicación y dale permiso a tu navegador!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
      },
      
    }
}
</script>

<style>

</style>