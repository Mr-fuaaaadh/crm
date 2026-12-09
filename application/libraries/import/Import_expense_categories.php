<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'libraries/import/App_import.php');

class Import_expense_categories extends App_import
{
    protected $notImportableFields = ['id'];

    protected $requiredFields = ['name'];

    public function __construct()
    {
        $this->addImportGuidelinesInfo('Upload a CSV with the columns Name and Description. Name is required. Existing categories and duplicate names in the CSV will be skipped.');

        parent::__construct();
    }

    public function perform()
    {
        $this->initialize();

        $seenNames = [];

        foreach ($this->getRows() as $rowNumber => $row) {
            $name = trim($this->checkNullValueAddedByUser($row[0] ?? ''));
            if ($name === '') {
                continue;
            }

            $description = trim($this->checkNullValueAddedByUser($row[1] ?? ''));
            $nameKey     = strtolower($name);

            if (isset($seenNames[$nameKey])) {
                continue;
            }
            $seenNames[$nameKey] = true;

            $this->ci->db->where('name', $name);
            if ($this->ci->db->count_all_results(db_prefix() . 'expenses_categories') > 0) {
                continue;
            }

            $category = [
                'name'        => $name,
                'description' => $description,
            ];

            if ($this->isSimulation()) {
                $this->simulationData[$rowNumber] = [
                    'name'        => e($category['name']),
                    'description' => e($category['description']),
                ];
                $this->incrementImported();
            } elseif ($this->ci->expenses_model->add_category($category)) {
                $this->incrementImported();
            }

            if ($this->isSimulation() && $rowNumber >= $this->maxSimulationRows) {
                break;
            }
        }
    }

    protected function failureRedirectURL()
    {
        return admin_url('expenses/import_categories');
    }
}
