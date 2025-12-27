<?php
session = $requestStack->getSession();
    }

    public function add(int $productId, int $quantity, string $color): void
    {
        $cart = $this->session->get('cart', []);
        $key = $productId . '_' . $color;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'productId' => $productId,
                'quantity' => $quantity,
                'color' => $color
            ];
        }

        $this->session->set('cart', $cart);
    }

    public function getCart(): array
    {
        return $this->session->get('cart', []);
    }

    public function getTotal(): int
    {
        $cart = $this->getCart();
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['quantity'];
        }
        return $total;
    }

    public function clear(): void
    {
        $this->session->remove('cart');
    }

    public function remove(string $key): void
    {
        $cart = $this->getCart();
        unset($cart[$key]);
        $this->session->set('cart', $cart);
    }
}
