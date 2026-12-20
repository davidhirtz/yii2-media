<?php

declare(strict_types=1);

namespace Hirtz\Media\Modules\Admin\Data;

use Hirtz\Media\Models\File;
use Hirtz\Media\Models\Folder;
use Hirtz\Media\Models\Queries\FileQuery;
use Hirtz\Skeleton\Data\ActiveDataProvider;
use Override;
use yii\data\Pagination;
use yii\data\Sort;

/**
 * @property FileQuery $query
 * @extends ActiveDataProvider<File>
 */
class FileActiveDataProvider extends ActiveDataProvider
{
    final public const string MISSING_ALT_TEXT = 'alt_text';

    public ?Folder $folder = null;
    public ?string $search = null;
    public ?int $status = null;
    public ?string $missing = null;

    public function __construct($config = [])
    {
        $this->query = File::find();
        parent::__construct($config);
    }

    #[Override]
    protected function prepareQuery(): void
    {
        $this->initQuery();
        parent::prepareQuery();
    }

    protected function initQuery(): void
    {
        if ($this->folder) {
            $this->query = $this->folder->getFiles();
        } else {
            $this->query->with(['folder']);
        }

        if (null !== $this->status) {
            $this->query->andWhere(['status' => $this->status]);
        }

        if ($this->missing === self::MISSING_ALT_TEXT) {
            $this->query->whereMissingAltText();
        }

        $this->query->matching($this->search);
    }

    /**
     * @param array<string, mixed>|Pagination|false $value
     */
    #[Override]
    public function setPagination($value): void
    {
        if (is_array($value)) {
            $value['defaultPageSize'] ??= 20;
        }

        parent::setPagination($value);
    }

    /**
     * @param array<string, mixed>|Sort|bool $value
     */
    #[Override]
    public function setSort($value): void
    {
        if (is_array($value)) {
            $value['defaultOrder'] ??= ['updated_at' => SORT_DESC];
        }

        parent::setSort($value);
    }
}
