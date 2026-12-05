<?php
namespace Test;

use INTERMediator\DB\Extending\AfterRead;
use INTERMediator\DB\UseSharedObjects;

class MorePostalCode extends UseSharedObjects implements AfterRead
{
    public function doAfterReadFromDB(array|null $result): array|null
    {
        return $result;
    }
}