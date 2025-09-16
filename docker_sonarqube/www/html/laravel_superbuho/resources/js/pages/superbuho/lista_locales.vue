<template>
 <div>
    <div class="title">
      <h2>Locales de votación asignados a tu usuario</h2>
    </div>

    <div class="row" v-show="cargando">
      <div class="col-md-4"></div>
      <div class="col-md-4">
        <h4 class="text-center description">Cargando lista.</h4>
        <img :src="`${publicPath}assets/img/celular.gif`" class="img-raised rounded-circle img-fluid">
      </div>
      <div class="col-md-4"></div>
    </div>
    <table class="table" id="mipersonal_table" v-show="colegios.length > 0">
      <thead>
        <tr>
          <th scope="col">Local de votación</th>
          <th scope="col">Ubicacion</th>
          <th scope="col">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(item,index) in colegios" :key="index">
          <th scope="row">
            <p>{{ item.local }}</p>
            <span><i class="material-icons">supervisor_account</i> {{ item.electores }}</span>
            <span><i class="material-icons">indeterminate_check_box</i> {{ item.mesas }}</span>
          </th>
          <td>
            <p><i class="material-icons">map</i>  {{ item.departamento }} {{ item.provincia }} {{ item.distrito }}</p>
            <p><i class="material-icons">room</i>  {{ item.direccion_local }}</p>
         </td>
          <td>
            <button type="button" v-on:click="registrar(item.contexto,item.direccion_local)" class="badge badge-pill badge-primary"><i class="material-icons">edit</i> Registrar</button>
            <button type="button" v-on:click="historial(item.contexto,item.direccion_local)" class="badge badge-pill badge-success"><i class="material-icons">menu_book</i> Historial</button>
            <button type="button" v-on:click="vips(item.contexto,item.direccion_local)" class="badge badge-pill badge-warning"><i class="material-icons">local_play</i> Vips</button>
              <button type="button" v-if="$route.params.modalidadservicio == 'jefe_operativo' || $route.params.modalidadservicio == 'oficial_control'" v-on:click="agentes_local(item.contexto,item.direccion_local)" class="badge badge-pill badge-dark"><i class="material-icons">child_care</i> Agentes</button>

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
    name : 'lista_locales',
    data () {
      return{
        locales_existentes: [],
        alert: false,
        cargando: false,
        cargartabla: 0,
        publicPath: document.getElementById("getAsset").href,
        configuracion: {
            headers: {
                // 'content-type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        },
        colegios: [],
        links: {
            colegios: 'get_colegios'
        }
      }
    },
    mounted(){
      console.log(this.$route.params.modalidadservicio)
      this.get_colegios();
    },
    methods:{
      get_colegios(){
        this.cargando = true;
        axios.post(this.publicPath+this.links.colegios,[],this.configuracion)
          .then(response => {
            console.log(response.data)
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
      registrar(contexto,nombre){
        console.log("registrar")
         if (navigator.geolocation) navigator.geolocation.getCurrentPosition(position => {
          alert("Debes activar el permiso de ubicación https://youtu.be/Sg03y6hLVRs?t=267");
            //Si es aceptada guardamos lo latitud y longitud
            if(position.coords.latitude){
              let codigo = btoa(contexto);
              let local = nombre;
              this.$router.push({
                name: 'registro_reducido',
                params: { codigo: codigo,local: local }
              });
            }else{
             alert("Debes activar el permiso de ubicación https://youtu.be/Sg03y6hLVRs?t=267");
            }
        }, function(error) {
          alert("Debes activar el permiso de ubicación https://youtu.be/Sg03y6hLVRs?t=267");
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
      agentes_local(contexto,nombre){
        if ("geolocation" in navigator){ 
        }else{
            return this.faltaubicacoin();
        }
        let codigo = btoa(contexto);
        let local = nombre;
        this.$router.push({
          name: 'agentes_local',
          params: { codigo: codigo,local: local }
        });
      },
      vips(contexto,nombre){
        if ("geolocation" in navigator){ 
        }else{
            return this.faltaubicacoin();
        }
        let codigo = btoa(contexto);
        let local = nombre;
        this.$router.push({
          name: 'vips',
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