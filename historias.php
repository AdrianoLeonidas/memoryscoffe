<?php
require_once 'config.php';

class historias {
    // Método privado para obter a conexão com o banco de dados
    private static function getConnection() {
        return new PDO(dbDrive . ':host=' . dbHost . ';dbname=' . dbName, dbUser, dbPass);
    }

    // Método para buscar uma história pelo ID
    public static function select(int $id) {
        try {
            $connPdo = self::getConnection();
            $sql = "SELECT * FROM historias WHERE id = :id";
            $stmt = $connPdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                throw new Exception("Sem registro de história.");
            }
        } catch (PDOException $e) {
            throw new Exception("Erro ao consultar história: " . $e->getMessage());
        }
    }

    // Método para buscar todas as histórias
    public static function selectAll() {
        try {
            $connPdo = self::getConnection();
            $sql = "SELECT * FROM historias";
            $stmt = $connPdo->prepare($sql);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                throw new Exception("Nenhuma história encontrada.");
            }
        } catch (PDOException $e) {
            throw new Exception("Erro ao consultar histórias: " . $e->getMessage());
        }
    }

    // Método para inserir uma nova história
    public static function insert($dados) {
        try {
            $connPdo = self::getConnection();
            $sql = "INSERT INTO historias (nome_cafe, historia) VALUES (:nome_cafe, :historia)";
            $stmt = $connPdo->prepare($sql);
            $stmt->bindValue(':nome_cafe', $dados['nome_cafe']);
            $stmt->bindValue(':historia', $dados['historia']);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return "Dados cadastrados com sucesso!";
            } else {
                throw new Exception("Erro ao inserir os dados.");
            }
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir dados: " . $e->getMessage());
        }
    }

    // Método para excluir uma história pelo ID
    public static function delete($id) {
        try {
            $connPdo = self::getConnection();
            $sql = "DELETE FROM historias WHERE id = :id";
            $stmt = $connPdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return "Dados excluídos com sucesso!";
            } else {
                throw new Exception("Erro ao excluir os dados.");
            }
        } catch (PDOException $e) {
            throw new Exception("Erro ao excluir dados: " . $e->getMessage());
        }
    }

    // Método para alterar os dados de uma história pelo ID
    public static function alterar($id, $dados) {
        try {
            $connPdo = self::getConnection();
            $sql = "UPDATE historias SET nome_cafe = :nome_cafe, historia = :historia WHERE id = :id";
            $stmt = $connPdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':nome_cafe', $dados['nome_cafe']);
            $stmt->bindValue(':historia', $dados['historia']);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return "Dados alterados com sucesso!";
            } else {
                throw new Exception("Erro ao alterar os dados.");
            }
        } catch (PDOException $e) {
            throw new Exception("Erro ao alterar dados: " . $e->getMessage());
        }
    }
}
?>
