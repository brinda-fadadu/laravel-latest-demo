<div class="rtl body-max-width pl-lg-4">
    <div class="pl-xs-1 container">
        <p class="title">
            {{ translate('Location') }}
        </p>
        <div>
            <x-producer.map :producers="[$shop]" :showAddress="true" />
        </div>
    </div>
</div>
