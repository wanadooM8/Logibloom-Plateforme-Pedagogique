<?php

use Database\Migrations\Concerns\EvaluationMigration;
use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/Concerns/EvaluationMigration.php';

return new class extends EvaluationMigration
{
    protected string $tableName = 'evaluer_n';

    protected string $evaluatedKey = 'id_notion';

    protected string $evaluatedTable = 'notions';

    protected function columns(Blueprint $table): void
    {
        parent::columns($table);

        $table->string('attribution_causale', 10)->nullable()->comment('interne, externe, effort ou chance');
    }
};
