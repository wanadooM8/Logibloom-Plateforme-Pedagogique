<?php

use Database\Migrations\Concerns\EvaluationMigration;

require_once __DIR__.'/Concerns/EvaluationMigration.php';

return new class extends EvaluationMigration
{
    protected string $tableName = 'evaluer_m_s';

    protected string $evaluatedForeignKey = 'metrique_id';

    protected string $evaluatedTable = 'metriques';

    protected string $evaluatedPrimaryKey = 'id_metrique';
};
