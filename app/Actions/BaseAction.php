<?php

namespace App\Actions;

use App\Traits\AuthorizeAble;
use Lorisleiva\Actions\Concerns\AsAction;

class BaseAction
{
    use AsAction;
    use AuthorizeAble;

    public function tryDelete($row, $make_message_session = false): bool
    {
        try {
            $row->delete();
            if ($make_message_session)
                $this->makeSuccessSessionMessage();
        } catch (\Throwable  $e) {
            if ($make_message_session)
                $this->makeErrorSessionMessage(__('cant_delete'));
            return false;
        }
        return true;
    }

    public function tryForceDelete($row, $make_message_session = false): bool
    {
        try {
            $row->forceDelete();
            if ($make_message_session)
                $this->makeSuccessSessionMessage();
        } catch (\Throwable  $e) {
            if ($make_message_session)
                $this->makeErrorSessionMessage(__('cant_delete'));
            return false;
        }
        return true;
    }

    public function tryDeleteForceDelete($model, $id, $make_message_session = false): bool
    {
        $row=$model::withTrashed()->findOrFail($id);
        try {
            $row->forceDelete();
            if ($make_message_session)
                $this->makeSuccessSessionMessage();
        } catch (\Throwable  $e) {
            if ($make_message_session)
                $this->makeErrorSessionMessage(__('cant_delete'));
            return false;
        }
        return true;
    }



    public function makeSuccessSessionMessage($message=null): void
    {
        toastr($message??__('success_response_message'), 'success');
    }

    public function makeErrorSessionMessage($message): void
    {
        toastr($message??__('error_response_message'), 'error');
    }


    public function getSearchQuery($url)
    {
        $queryString = parse_url($url, PHP_URL_QUERY);
        parse_str($queryString, $queryParams);
        $searchValue = isset($queryParams['search']) ? $queryParams['search'] : null;

        return $searchValue;
    }
}
