export const functions = {
    alertas_error(err){
        console.log(err);
        if(err.response.status === 401 || err.response.status === 419){
            this.messaje_warning('No se puede contactar con la página, revise su conexión, puede que estemos presentando problemas (ERR_CONNECTION_REFUSED)');
        }else if(err.response.status === 302){
            this.messaje_warning('No se puede contactar con la página - 302');
        }else if(err.response.status === 500){
            this.messaje_warning('No podemos obtener una respuesta de la página - 500');
        }else{
            this.messaje_warning('Ocurrio un error');
        }
        
    },
    messaje_warning(message){
        if(message == 'No se puede contactar con la página, revise su conexión, puede que estemos presentando problemas (ERR_CONNECTION_REFUSED)' ||
        message == 'No se puede contactar con la página - 302' ||
        message == 'No podemos obtener una respuesta de la página - 500' 
        
        ){

            if (window.confirm(message)) {
                window.location.href="https://dirin.policia.gob.pe:8081/superbuho"
              }


            // this.$swal({
            //     showClass: {
            //         popup: 'animate__animated animate__fadeInDown'
            //     },
            //     hideClass: {
            //         popup: 'animate__animated animate__fadeOutUp'
            //     },
            //     icon: 'warning',
            //     title: message,
            //     showCancelButton: false,
            //     confirmButtonColor: '#3085d6',
            //     confirmButtonText: 'Volver a iniciar Sesión'
                
            // }).then((result) => {
            //     if (result.isConfirmed) {
            //         window.location.href=window.location.href
            //     }
            // })
        }else{
            alert(message);
            // if (window.confirm(message)) {
            //     window.location.href="https://dirin.policia.gob.pe:8081/superbuho"
            //   }
            // this.$swal({
            //     showClass: {
            //         popup: 'animate__animated animate__fadeInDown'
            //     },
            //     hideClass: {
            //         popup: 'animate__animated animate__fadeOutUp'
            //     },
            //     icon: 'warning',
            //     text: message,
            //     footer: '<a class="text-danger">¿Tienes errores? Comunicate soporte</a>'
            // })
          
        }
     
    },
    
  };