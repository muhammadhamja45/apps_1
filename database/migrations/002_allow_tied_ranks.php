<?php

declare(strict_types=1);

return static function (PDO $db): void {
    if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql') {
        $db->exec('ALTER TABLE topsis_calculation_details
                   DROP CONSTRAINT IF EXISTS topsis_calculation_details_calculation_id_rank_position_key');
        return;
    }

    $indexes = $db->query("SELECT INDEX_NAME FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'topsis_calculation_details' AND NON_UNIQUE = 0
        GROUP BY INDEX_NAME
        HAVING GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) = 'calculation_id,rank_position'")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($indexes as $index) {
        $index = str_replace('`', '``', (string) $index);
        $db->exec("ALTER TABLE topsis_calculation_details DROP INDEX `{$index}`");
    }
};
