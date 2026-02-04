    
    $(document).ready(function(){
        $("#btn_enviar").click(function(){
            let correo=$("#txt_correo").val();
            let descripcion=$("#txt_descripcion").val();
            let url_post=Routing.generate("guardar_post");
            let datos={
                'correo':correo,
                'descripcion':descripcion
            }
            $.ajax({
                url:url_post,
                type:'POST',
                cache:false,
                data:datos,
                dataType:'json',
                success:function(data){
                    console.log(data)
                }
            })
        })
    })

