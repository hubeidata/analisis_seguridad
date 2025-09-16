<template>
 <div>
    <div class="title">
      <h2>Lista de locales de votación</h2>
    </div>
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
          <th scope="col">Nombre del local</th>
          <th scope="col">Ubicacion</th>
          <th scope="col">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(item,index) in colegios" :key="index">
          <th scope="row" v-text="item.local"></th>
          <td>DEP:{{ item.departamento }}<br>PROV:{{ item.provincia }}<br>DIS:{{ item.distrito }}</td>
          <td>
            <button type="button" v-on:click="registrar(item.contexto,item.local)" class="badge badge-pill badge-primary">Registrar reporte</button>
            <button type="button" v-on:click="historial(item.contexto,item.local)" class="badge badge-pill badge-success">Historial</button>
            <button type="button" v-on:click="rqs(item.contexto,item.local)" class="badge badge-pill badge-danger">Requisitorias</button>
             <button type="button" v-on:click="vips(item.contexto,item.local)" class="badge badge-pill badge-warning">Personalidades</button>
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
export default {
    name : 'colegios',
    data () {
      return{
        alert: false,
        cargando: true,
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
        }
      }
    },
    mounted(){
      this.get_colegios();
    },
    methods:{
      get_colegios(){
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
      },
      registrar(contexto,nombre){
        if ("geolocation" in navigator){ 
        }else{
            return this.faltaubicacoin();
        }
        let codigo = btoa(contexto);
        let local = nombre;
        this.$router.push({
          name: 'registro',
          params: { codigo: codigo,local: local }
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
      rqs(contexto,nombre){
        if ("geolocation" in navigator){ 
        }else{
            return this.faltaubicacoin();
        }
         let codigo = btoa(contexto);
        let local = nombre;
        this.$router.push({
          name: 'rqs',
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
            Vue.swal({
                icon: 'error',
                title: 'No encontrado',
                text: 'No hay ninguna coincidencia con la base de datos!',
                footer: '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>'
            });
      },
      faltaubicacoin(){
            Vue.swal({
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