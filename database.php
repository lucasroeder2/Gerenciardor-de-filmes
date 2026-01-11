<?php
class DB
{
    private $db;


    public function __construct()
    {
        $this->db = new PDO('sqlite:database.sqlite');
    }

    public function filmes()
    {
        
        $query = $this->db->query("select * from filmes");
        $itens = $query->fetchAll();
        return array_map(fn($item) => Filme::make($item), $itens);
    }

    public function filme($id)
    {
        $sql = "select * from filmes";
        $sql .= " where id = " . $id;
        $query = $this->db->query($sql);
        $itens = $query->fetchAll();
        return array_map(fn($item) => Filme::make($item), $itens)[0];
        // mesma coisa q array_map
        // $retorno = [];
        // foreach ($itens as $item) {
        //     return $retorno[] = Filme::make($item);
        // }
        // return $retorno[0];
    }
}
