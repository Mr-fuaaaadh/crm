<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'libraries/import/App_import.php');

class Import_ticket_services extends App_import
{
    protected $notImportableFields = ['serviceid'];

    protected $requiredFields = ['name'];

    public function __construct()
    {
        $this->addImportGuidelinesInfo('Upload a CSV with a Name column. Blank names, existing services, and duplicate names in the CSV will be skipped.');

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

            $nameKey = strtolower($name);
            if (isset($seenNames[$nameKey])) {
                continue;
            }
            $seenNames[$nameKey] = true;

            $this->ci->db->where('name', $name);
            if ($this->ci->db->count_all_results(db_prefix() . 'services') > 0) {
                continue;
            }

            if ($this->isSimulation()) {
                $this->simulationData[$rowNumber] = ['name' => e($name)];
                $this->incrementImported();
            } elseif ($this->ci->tickets_model->add_service(['name' => $name])) {
                $this->incrementImported();
            }

            if ($this->isSimulation() && $rowNumber >= $this->maxSimulationRows) {
                break;
            }
        }
    }

    protected function failureRedirectURL()
    {
        return admin_url('tickets/import_services');
    }
}
