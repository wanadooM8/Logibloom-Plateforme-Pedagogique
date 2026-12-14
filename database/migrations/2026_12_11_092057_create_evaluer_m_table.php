<?php

use Database\Migrations\Concerns\EvaluationMigration;

require_once __DIR__.'/Concerns/EvaluationMigration.php';

return new class extends EvaluationMigration
{
    protected string $tableName = 'evaluer_m';

    protected string $evaluatedKey = 'id_metrique';

    protected string $evaluatedTable = 'metriques';

    protected bool $noteIsNullable = true;
};
