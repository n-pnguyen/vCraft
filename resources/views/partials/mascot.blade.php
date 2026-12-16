<div id="mascot-root" data-full="{{ $full ? 1 : 0 }}"
     data-list="{{ route('api.v1.quiz.index') }}"
     data-answer="{{ route('api.v1.quiz.answer', ['question' => 'QUESTION']) }}"
     data-explore="{{ route('explore') }}"
     data-products="{{ route('products.index') }}"
     data-workshops="{{ route('workshops.index') }}"></div>
