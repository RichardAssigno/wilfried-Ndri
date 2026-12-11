<?php

namespace App\Support;

use App\Models\Commande;
use App\Models\Contact;

final class AdminTopbar
{
    public static function notifications(): array
    {
        $orders = Commande::where('statut', 'nouvelle');
        $messages = Contact::where('statut', 'non_lu');
        $orderCount = (clone $orders)->count();
        $messageCount = (clone $messages)->count();
        return [
            'count' => $orderCount + $messageCount,
            'groups' => [
                [
                    'title' => 'Nouvelles commandes', 'icon' => 'fa-shopping-bag', 'count' => $orderCount,
                    'url' => route('admin.commandes.index', ['statut' => 'nouvelle']),
                    'items' => $orders->latest('id')->limit(3)->get(['id','nom','prenoms'])->map(fn ($order) => [
                        'title' => 'Commande #'.$order->id,
                        'description' => trim($order->prenoms.' '.$order->nom),
                        'url' => route('admin.commandes.show', $order),
                    ]),
                ],
                [
                    'title' => 'Messages non lus', 'icon' => 'fa-envelope', 'count' => $messageCount,
                    'url' => route('admin.contacts.index'),
                    'items' => $messages->latest('id')->limit(3)->get(['id','nom','sujet'])->map(fn ($message) => [
                        'title' => $message->nom, 'description' => $message->sujet,
                        'url' => route('admin.contacts.show', $message),
                    ]),
                ],
            ],
        ];
    }
}
