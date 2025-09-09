<?php
/**
 * SimpleXLSX - Simple Excel file reader for .xlsx files
 * 
 * This is a simplified version of SimpleXLSX for reading Excel files
 * without requiring complex dependencies like PhpSpreadsheet.
 * 
 * @author Shuchkin Sergey
 * @version 0.8.3
 * @license MIT
 */

class SimpleXLSX {
    public $rows = array();
    public $sheets = array();
    public $sheetNames = array();
    public $sheetIndex = 0;
    public $error = false;
    public $errno = 0;
    
    public function __construct($filename = null) {
        if ($filename) {
            $this->load($filename);
        }
    }
    
    public static function parse($filename) {
        $xlsx = new self();
        return $xlsx->load($filename) ? $xlsx : false;
    }
    
    public function load($filename) {
        if (!file_exists($filename)) {
            $this->error = 'File not found: ' . $filename;
            return false;
        }
        
        $zip = new ZipArchive();
        if ($zip->open($filename) !== TRUE) {
            $this->error = 'Cannot open file: ' . $filename;
            return false;
        }
        
        // Read shared strings
        $sharedStrings = array();
        if (($index = $zip->locateName('xl/sharedStrings.xml')) !== false) {
            $data = $zip->getFromIndex($index);
            if ($data) {
                $xml = simplexml_load_string($data);
                if ($xml) {
                    foreach ($xml->si as $si) {
                        $sharedStrings[] = (string)$si->t;
                    }
                }
            }
        }
        
        // Read workbook
        if (($index = $zip->locateName('xl/workbook.xml')) !== false) {
            $data = $zip->getFromIndex($index);
            if ($data) {
                $xml = simplexml_load_string($data);
                if ($xml) {
                    foreach ($xml->sheets->sheet as $sheet) {
                        $this->sheetNames[] = (string)$sheet['name'];
                    }
                }
            }
        }
        
        // Read worksheet
        $sheetFile = 'xl/worksheets/sheet' . ($this->sheetIndex + 1) . '.xml';
        if (($index = $zip->locateName($sheetFile)) !== false) {
            $data = $zip->getFromIndex($index);
            if ($data) {
                $this->parseWorksheet($data, $sharedStrings);
            }
        }
        
        $zip->close();
        return true;
    }
    
    private function parseWorksheet($data, $sharedStrings) {
        $xml = simplexml_load_string($data);
        if (!$xml) {
            $this->error = 'Cannot parse worksheet XML';
            return;
        }
        
        $rows = array();
        $maxRow = 0;
        $maxCol = 0;
        
        // Verificar que existe sheetData
        if (!isset($xml->sheetData) || !isset($xml->sheetData->row)) {
            $this->error = 'No sheet data found in worksheet';
            return;
        }
        
        // Parse cells
        foreach ($xml->sheetData->row as $row) {
            $rowNum = (int)$row['r'];
            $maxRow = max($maxRow, $rowNum);
            
            $rowData = array();
            if (isset($row->c)) {
                foreach ($row->c as $cell) {
                    $cellRef = (string)$cell['r'];
                    if (empty($cellRef)) {
                        continue;
                    }
                    
                    $col = $this->getColumnIndex($cellRef);
                    $maxCol = max($maxCol, $col);
                    
                    $value = '';
                    $type = (string)$cell['t'];
                    
                    if ($type === 's') {
                        // Shared string
                        $index = (int)$cell->v;
                        if (isset($sharedStrings[$index])) {
                            $value = $sharedStrings[$index];
                        }
                    } else {
                        // Direct value
                        $value = (string)$cell->v;
                    }
                    
                    $rowData[$col] = $value;
                }
            }
            
            $rows[$rowNum] = $rowData;
        }
        
        // Convert to array format
        $this->rows = array();
        for ($r = 1; $r <= $maxRow; $r++) {
            $row = array();
            for ($c = 0; $c <= $maxCol; $c++) {
                $row[] = isset($rows[$r][$c]) ? $rows[$r][$c] : '';
            }
            $this->rows[] = $row;
        }
    }
    
    private function getColumnIndex($cellRef) {
        // Extraer solo la parte de la columna (letras) de la referencia de celda
        $colStr = preg_replace('/[0-9]/', '', $cellRef);
        if (empty($colStr)) {
            return 0;
        }
        
        $col = 0;
        $strlen = strlen($colStr);
        for ($i = 0; $i < $strlen; $i++) {
            $col = $col * 26 + (ord($colStr[$i]) - ord('A') + 1);
        }
        return $col - 1;
    }
    
    public function rows() {
        return $this->rows;
    }
    
    public function rowsEx() {
        return $this->rows;
    }
    
    public function dimension() {
        if (empty($this->rows)) {
            return array(0, 0);
        }
        return array(count($this->rows), count($this->rows[0]));
    }
    
    public function sheetNames() {
        return $this->sheetNames;
    }
    
    public function sheetCount() {
        return count($this->sheetNames);
    }
    
    public function getError() {
        return $this->error;
    }
}
