<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Order\CreateOrderAction;
use App\Actions\Order\DeleteOrderAction;
use App\Actions\Order\UpdateOrderAction;
use App\Data\CreateOrderData;
use App\Data\UpdateOrderData;
use App\Http\Controllers\Concerns\HasPagination;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    use AuthorizesRequests;
    use HasPagination;

    public function __construct(
        private readonly CreateOrderAction $createOrderAction,
        private readonly UpdateOrderAction $updateOrderAction,
        private readonly DeleteOrderAction $deleteOrderAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = $request->user()
            ->orders()
            ->withDetails();

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->latest()->paginate($this->getPerPage($request));

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $data = CreateOrderData::fromRequest($request);
        $order = $this->createOrderAction->execute($data);

        return response()->json([
            'message' => 'Order created successfully.',
            'order' => new OrderResource($order),
        ], Response::HTTP_CREATED);
    }

    public function show(Order $order): JsonResponse
    {
        $this->authorize('view', $order);

        return response()->json([
            'order' => new OrderResource($order->loadWithDetails()),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): JsonResponse
    {
        $this->authorize('update', $order);

        $data = UpdateOrderData::fromRequest($request);
        $order = $this->updateOrderAction->execute($order, $data);

        return response()->json([
            'message' => 'Order updated successfully.',
            'order' => new OrderResource($order),
        ]);
    }

    public function destroy(Order $order): JsonResponse
    {
        $this->authorize('delete', $order);

        $this->deleteOrderAction->execute($order);

        return response()->json([
            'message' => 'Order deleted successfully.',
        ]);
    }
}
