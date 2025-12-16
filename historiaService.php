<?php
// Este arquivo é o arquivo de controle para os serviços relacionados à classe Historias.
include 'historias.php';

class historiaService
{
    // Método para consulta de dados: GET
    public function get($id = null)
    {
        if ($id) { // Se existe ID, chama a operação: select($id)
            return historias::select($id);
        } else { // Se não existe ID, chama a operação: selectAll()
            return historias::selectAll();
        }
    }

    // Método para inserção de dados: POST
    public function post()
    {
        // Dados recebidos em formato JSON:
        // Transformar os dados em texto normal para serem utilizados no BD
        $dados = json_decode(file_get_contents('php://input'), true, 512);
        if ($dados == null) {
            throw new Exception("Faltaram as informações para incluir!");
        }
        return historias::insert($dados);
    }

    // Método para exclusão de dados: DELETE
    public function delete($id = null)
    {
        if ($id == null) {
            throw new Exception("Faltou o código!");
        }
        return historias::delete($id);
    }

    // Método para alteração de dados: PUT
    public function put($id = null)
    {
        if ($id == null) {
            throw new Exception("Faltou o código!");
        } else {
            // Dados recebidos em formato JSON:
            // Transformar os dados em texto normal para serem utilizados no BD
            $dados = json_decode(file_get_contents('php://input'), true, 512);
            if ($dados == null) {
                throw new Exception("Faltaram as informações para alterar!");
            } else {
                return historias::alterar($id, $dados);
            }
        }
    }
}
?>
