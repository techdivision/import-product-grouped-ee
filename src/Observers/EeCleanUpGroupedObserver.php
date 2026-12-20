<?php
/**
 * Copyright (c) 2024 TechDivision GmbH <info@techdivision.com> - TechDivision GmbH
 *
 * This source file is subject to the MIT License that is available at
 * https://opensource.org/licenses/MIT
 */
declare(strict_types=1);

namespace TechDivision\Import\Product\Grouped\Ee\Observers;

use TechDivision\Import\Product\Grouped\Observers\CleanUpGroupedProductRelationObserver;

/**
 * @copyright Copyright (c) 2024 TechDivision GmbH <info@techdivision.com> - TechDivision GmbH
 * @link http://www.techdivision.com
 * @author MET <met@techdivision.com>
 */
class EeCleanUpGroupedObserver extends CleanUpGroupedProductRelationObserver
{
    /**
     * Return's the PK to create the grouped product => child relation.
     *
     * @return int The PK to create the relation with
     */
    protected function getLastPrimaryKey(): int
    {
        return (int)$this->getSubject()->getLastRowId();
    }
}
