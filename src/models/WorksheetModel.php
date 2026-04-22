<?php
class WorksheetModel
{
    private $dataFile;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../../data/worksheets.json';
    }

    private function loadData()
    {
        $json = file_get_contents($this->dataFile);
        return json_decode($json, true);
    }

    public function getByLevel($level)
    {
        $all = $this->loadData();
        $result = [];
        foreach ($all as $ws) {
            if ($ws['level'] === $level) {
                $result[] = $ws;
            }
        }
        return $result;
    }

    public function getById($id)
    {
        $all = $this->loadData();
        foreach ($all as $ws) {
            if ($ws['id'] == $id) {
                return $ws;
            }
        }
        return null;
    }
}