<?php

use Database\Migrations\Concerns\EvaluationMigration;

require_once __DIR__.'/Concerns/EvaluationMigration.php';

return new class extends EvaluationMigration
{
    protected string $tableName = 'evaluer_n_s';

    protected string $evaluatedForeignKey = 'notion_id';

    protected string $evaluatedTable = 'notions';

    protected string $evaluatedPrimaryKey = 'id_notion';
};
