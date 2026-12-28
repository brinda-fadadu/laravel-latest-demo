<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;

class GatewayLogService
{
    protected Setting $gateway;

    public function __construct(protected string $name)
    {
        $this->gateway = Setting::query()
            ->where('key_name', $name)
            ->firstOrFail();
    }

    protected function baseActivity(string $event, Model $model, array $props = [], ?string $description = 'default')
    {
        return activity('gateway')
            ->performedOn($this->gateway)
            ->causedBy($model)
            ->withProperties($props)
            ->event("{$this->name}:{$event}")
            ->log($description);
    }

    public function logSuccessfulConnection(Model $model, ?array $additionalInfo = [])
    {
        $description = 'Successfully connected to ' . $this->gateway->key_name;
        $this->baseActivity('onSuccess-connection', $model, $additionalInfo, $description);
    }

    public function logFailedConnection(Model $model, ?array $additionalInfo = [])
    {
        $description = 'Failed to connect to ' . $this->gateway->key_name;
        $this->baseActivity('onFailed-connection', $model, $additionalInfo, $description);
    }

    public function logSuccessfulDisconnection(Model $model, ?array $additionalInfo = [])
    {
        $description = 'Successfully disconnected from ' . $this->gateway->key_name;
        $this->baseActivity('onSuccess-disconnection', $model, $additionalInfo, $description);
    }

    public function logFailedDisconnection(Model $model, ?array $additionalInfo = [])
    {
        $description = 'Unable to disconnect from ' . $this->gateway->key_name;
        $this->baseActivity('onFailed-disconnection', $model, $additionalInfo, $description);
    }

    public function logSuccessfulPayment(Model $model, ?array $additionalInfo = [])
    {
        $description = 'Successfully settled payment';
        $this->baseActivity('onSuccess-payment', $model, $additionalInfo, $description);
    }

    public function logFailedPayment(Model $model, ?array $additionalInfo = [], $description = 'Failed to settle payment')
    {
        $this->baseActivity('onFailed-payment', $model, $additionalInfo, $description);
    }

    public function logSuccessfulRefund(Model $model, ?array $additionalInfo = [])
    {
        $description = 'Successfully refunded payment';
        $this->baseActivity('onSuccess-refund', $model, $additionalInfo, $description);
    }

    public function logFailedRefund(Model $model, ?array $additionalInfo = [], $description = 'Failed to refund payment')
    {
        $this->baseActivity('onFailed-refund', $model, $additionalInfo, $description);
    }
}