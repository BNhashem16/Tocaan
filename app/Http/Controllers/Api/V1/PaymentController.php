<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Payment\ProcessPaymentAction;
use App\Data\ProcessPaymentData;
use App\Http\Controllers\Concerns\HasPagination;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentGateways\PaymentResult;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    use AuthorizesRequests;
    use HasPagination;

    public function __construct(
        private readonly ProcessPaymentAction $processPaymentAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $payments = Payment::query()
            ->whereHas('order', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with('order')
            ->latest()
            ->paginate($this->getPerPage($request));

        return PaymentResource::collection($payments);
    }

    public function orderPayments(Request $request, Order $order): AnonymousResourceCollection
    {
        $this->authorize('view', $order);

        $payments = $order->payments()
            ->latest()
            ->paginate($this->getPerPage($request));

        return PaymentResource::collection($payments);
    }

    public function store(ProcessPaymentRequest $request, Order $order): JsonResponse
    {
        $this->authorize('processPayment', $order);

        $data = ProcessPaymentData::fromRequest($request, $order);
        $result = $this->processPaymentAction->execute($data);

        return response()->json([
            'message' => $this->buildResponseMessage($result['result']),
            'payment' => new PaymentResource($result['payment']),
        ], $this->determineStatusCode($result['result']));
    }

    public function show(Payment $payment): JsonResponse
    {
        $payment->load('order');

        $this->authorize('view', $payment);

        return response()->json([
            'payment' => new PaymentResource($payment),
        ]);
    }

    private function buildResponseMessage(PaymentResult $result): string
    {
        return match (true) {
            $result->isSuccessful() => 'Payment processed successfully.',
            $result->isPending() => 'Payment is pending confirmation.',
            default => 'Payment failed: '.($result->errorMessage ?? 'Unknown error'),
        };
    }

    private function determineStatusCode(PaymentResult $result): int
    {
        return $result->isSuccessful()
            ? Response::HTTP_CREATED
            : Response::HTTP_OK;
    }
}
