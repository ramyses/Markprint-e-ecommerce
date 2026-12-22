<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\UpdateShippingAddressRequest;
use App\Models\ArtRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $section = $this->resolveSection($request->string('secao')->toString());

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with('items')
            ->latest()
            ->take(10)
            ->get();

        $artRequests = ArtRequest::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('store.account.index', [
            'user' => $user,
            'section' => $section,
            'orders' => $orders,
            'artRequests' => $artRequests,
        ]);
    }

    public function updateProfile(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('account', ['secao' => 'dados'])
            ->with('status', 'Dados atualizados.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validateWithBag('updatePassword', [
                'current_password' => ['required', 'current_password'],
                'password' => ['required', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('account', ['secao' => 'senha']));
        }

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('account', ['secao' => 'senha'])
            ->with('status', 'Senha atualizada.');
    }

    public function updateAddress(UpdateShippingAddressRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()
            ->route('account', ['secao' => 'endereco'])
            ->with('status', 'Endereço salvo.');
    }

    protected function resolveSection(string $section): string
    {
        $allowed = ['pedidos', 'artes', 'dados', 'endereco', 'senha'];

        return in_array($section, $allowed, true) ? $section : 'pedidos';
    }
}
