<?php
class clsservicios
{
    // Método de prueba opcional para descartar fallas de SOAP
    public function ping($msg)
    {
        return ['ok' => true, 'echo' => $msg];
    }

    public function sp_Acceso($usu, $pwd)
    {
        $datos = [];

        // Conexión LOCAL
        //$conn = @mysqli_connect("127.0.0.1", "root", "12345678", "BD_PROSOFT", 3306);
        // Conexión AWS
        $conn = @mysqli_connect("dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT", 3306);
        if (!$conn) {
            return ['BAN' => '0', 'ERR' => 'No conecta MySQL: ' . mysqli_connect_error()];
        }
        mysqli_set_charset($conn, 'utf8mb4');

        // Sanitiza inputs (mejor: parámetros preparados, aquí mínimo escapado)
        $usu = mysqli_real_escape_string($conn, $usu);
        $pwd = mysqli_real_escape_string($conn, $pwd);

        // Llamada al SP
        $cmdSql = "CALL SP_ACCESO('$usu','$pwd');";
        $rs = mysqli_query($conn, $cmdSql);

        if ($rs === false) {
            $err = mysqli_error($conn);
            mysqli_close($conn);
            return ['BAN' => '0', 'ERR' => 'Fallo CALL: ' . $err];
        }

        if (mysqli_num_rows($rs) > 0) {
            // Se asume que el SP devuelve: usu_ban, usu_cve_usuario, usu_nombre, usu_usuario, rol_nombre
            $row = mysqli_fetch_assoc($rs);
            $ban = isset($row['USU_BAN']) ? (string) $row['USU_BAN'] : '0';

            if ($ban === '1') {
                $datos = [
                    'BAN' => '1',
                    'CVE' => $row['USU_CVE_USUARIO'] ?? null,
                    'NOM' => $row['USU_NOMBRE'] ?? null,
                    'USU' => $row['USU_USUARIO'] ?? null,
                    'ROL' => $row['ROL_NOMBRE'] ?? null,
                ];
            } else {
                $datos = ['BAN' => '0'];
            }
        } else {
            $datos = ['BAN' => '0'];
        }

        mysqli_free_result($rs);
        // Limpia posibles resultsets extra de CALL
        while (mysqli_more_results($conn)) {
            mysqli_next_result($conn);
        }

        mysqli_close($conn);
        return $datos;
    }

    // VISTA vwRptArticulos
    public function vwRptArticulos()
    {
        // Variable para recepción de estatus+datos
        $datos = array();

        // Se estructura el comando SQL para ejecutar 
        $cmdSql = "select * from VWRPTARTICULOS;";

        $i = 0; // <------ variable para controlar los registros del arreglo

        // CONEXIÓN LOCAL
        // if ($conn = mysqli_connect("127.0.0.1", "root", "12345678", "BD_PROSOFT", 3306)) {
        // CONEXIÓN AWS
        if($conn = @mysqli_connect("dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT", 3306)){
            // Ejecución del comando SQL y recibir resultados (recordset)
            $renglon = mysqli_query($conn, $cmdSql);

            // Ciclo para lectura de registros

            while ($resultado = mysqli_fetch_assoc($renglon)) {
                // Vaciado de datos en el arreglo de salida                
                $datos[$i]["CLAVE"] = $resultado["CLAVE"];
                $datos[$i]["NOMBRE"] = $resultado["NOMBRE"];
                $datos[$i]["DESCRIPCION"] = $resultado["DESCRIPCION"];
                $datos[$i]["EXISTENCIAS"] = $resultado["EXISTENCIAS"];
                $datos[$i]["PRECIO"] = $resultado["PRECIO"];
                $datos[$i]["FOTO"] = $resultado["FOTO"];
                $datos[$i]["MODELO"] = $resultado["MODELO"];
                $datos[$i]["FAMILIA"] = $resultado["FAMILIA"];
                $i++;
            }
            // Cerrar conexión
            mysqli_close($conn);
        }
        // Retornar el arreglo formateado y con los datos de resultado
        return $datos;
    }

    // rptUsuarios
        // PROGRAMACIÓN DE MÉTODOS
    public function sp_InsUsuario($nom, $pat, $mat, $tel, $mail, $usu, $pwd, $rol){
    
        // Se estructura el comando SQL para ejecutar 
        $cmdSql = "call SP_INSUSUARIO('$nom','$pat','$mat','$tel','$mail','$usu','$pwd','$rol');";

        // -------------------------------------------------
        // Variable para recepción de estatus+datos
        $datos=array();
        
        
        // if($conn = mysqli_connect("127.0.0.1", "root", "12345678", "BD_PROSOFT", 3306) ){
        if($conn = @mysqli_connect("dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT", 3306)){
            // Ejecución del comando SQL y recibir resultados (recordset)
            $renglon = mysqli_query($conn, $cmdSql);
            
            if (mysqli_num_rows($renglon) > 0) {
                // Ciclo para lectura de registros
                while($resultado = mysqli_fetch_assoc($renglon) ){
                    $datos[0]["BAN"] = $resultado["USU_BAN"];
                }
            }
            else 
                $datos[0]["BAN"] = "0";        
            
            // Cerrar conexión
            mysqli_close($conn);
        }
        // Retornar el arreglo formateado y con los datos de resultado
        return $datos;

    }
    // -------------------------    

 // VISTA vwRptUsuario
    public function vwRptUsuarios(){
        // Variable para recepción de estatus+datos
        $datos=array();

        // Se estructura el comando SQL para ejecutar 
        $cmdSql = "select * from VWRPTUSUARIOS;";

        $i = 0; // <------ variable para controlar los registros del arreglo

        
        //if($conn = mysqli_connect("127.0.0.1", "root", "12345678", "BD_PROSOFT", 3306) ){
        if($conn = @mysqli_connect("dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT", 3306)){
            // Ejecución del comando SQL y recibir resultados (recordset)
            $renglon = mysqli_query($conn, $cmdSql);
            
            // Ciclo para lectura de registros
            
            while($resultado = mysqli_fetch_assoc($renglon) ){
                // Vaciado de datos en el arreglo de salida                
                $datos[$i]["CLAVE"] = $resultado["CLAVE"];
                $datos[$i]["NOMBRE"] = $resultado["NOMBRE"];
                $datos[$i]["USUARIO"] = $resultado["USUARIO"];
                $datos[$i]["EMAIL"] = $resultado["EMAIL"];
                $datos[$i]["ROL"] = $resultado["ROL"];
                $i++;
            }
            // Cerrar conexión
            mysqli_close($conn);
        }
        // Retornar el arreglo formateado y con los datos de resultado
        return $datos;
    }

            // ===================================================
        // VISTA DE USUARIO POR ID
        // ===================================================
        public function vwUsuarioXId($id)
        {
            $datos = array();
            $cmdSql = "SELECT * FROM VWRPTUSUARIOS WHERE CLAVE = $id;";
            //if ($conn = mysqli_connect("127.0.0.1", "root", "12345678", "BD_PROSOFT", 3306)) {
            if($conn = @mysqli_connect("dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT", 3306)){  
                $renglon = mysqli_query($conn, $cmdSql);
                if ($renglon && mysqli_num_rows($renglon) > 0) {
                    $datos = mysqli_fetch_assoc($renglon);
                }
                mysqli_close($conn);
            }
            return $datos;
        }

        // ===================================================
        // PROCEDIMIENTO PARA ACTUALIZAR USUARIO
        // ===================================================
        public function sp_UpdUsuario($id, $nom, $pat, $mat, $tel, $mail, $usu, $pwd, $rol)
        {
            $cmdSql = "CALL SP_UPDUSUARIO('$id','$nom','$pat','$mat','$tel','$mail','$usu','$pwd','$rol');";
            $datos = array();

            //if ($conn = mysqli_connect("127.0.0.1", "root", "12345678", "BD_PROSOFT", 3306)) {
            if($conn = @mysqli_connect("dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT", 3306)){
                $renglon = mysqli_query($conn, $cmdSql);
                if ($renglon && mysqli_num_rows($renglon) > 0) {
                    while ($resultado = mysqli_fetch_assoc($renglon)) {
                        $datos[0]["BAN"] = $resultado["usu_ban"];
                    }
                } else {
                    $datos[0]["BAN"] = "0";
                }
                mysqli_close($conn);
            }
            return $datos;
        }

        // ===================================================
        // PROCEDIMIENTO PARA ELIMINAR USUARIO
        // ===================================================
        public function sp_DelUsuario($id)
        {
            $cmdSql = "CALL SP_DELUSUARIO('$id');";
            $datos = array();

            //if ($conn = mysqli_connect("127.0.0.1", "root", "12345678", "BD_PROSOFT", 3306)) {
            if($conn = @mysqli_connect("dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT", 3306)){
                $renglon = mysqli_query($conn, $cmdSql);
                if ($renglon && mysqli_num_rows($renglon) > 0) {
                    while ($resultado = mysqli_fetch_assoc($renglon)) {
                        $datos[0]["BAN"] = $resultado["usu_ban"];
                    }
                } else {
                    $datos[0]["BAN"] = "0";
                }
                mysqli_close($conn);
            }
            return $datos;
        }

}
