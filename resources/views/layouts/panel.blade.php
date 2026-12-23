@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isOwner() ? 'layouts.owner' : 'layouts.customer'))
