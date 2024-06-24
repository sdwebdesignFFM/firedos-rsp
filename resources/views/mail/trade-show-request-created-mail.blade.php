<x-mail::message>

# Hi Marketing Team,
A new trade show request has been created. <br>Here are the details:<br>
<br>

## Contact Information
---
**First Name:** {{ $tradeShowRequest->first_name }}<br>
**Last Name:** {{ $tradeShowRequest->last_name }}<br>
**Email:** {{ $tradeShowRequest->email }}<br><br>



## Trade Show Information
---
- **Trade Show Name:** <br>{{ $tradeShowRequest->trade_show_name }}<br><br>
- **Trade Show Start Date:**<br> {{ $tradeShowRequest->starts_at->format('Y-m-d') }}<br><br>
- **Trade Show End Date:**<br> {{ $tradeShowRequest->ends_at->format('Y-m-d') }}<br><br>
- **Trade Show Location:**<br> {{ $tradeShowRequest->location }}<br><br>
**Present Exhibits:**
@foreach ($tradeShowRequest->exhibits_details as $item)
- {{ $item }}<br>
@endforeach
<br><br>
- **Tools Needed:**<br> {{ $tradeShowRequest->tools_needed }}<br><br>
- **Shipping Method:**<br> {{ $tradeShowRequest->shipping_method }}<br><br>

## Marketing Materials
---
**Banners:**
@forelse($tradeShowRequest->banners as $banner)
- **Type:** {{ $banner['type']}}<br>
- **Quantity:** {{ $banner['quantity'] }}<br>
@empty
- No Banners Needed
@endforelse
<br>

**Roll-Ups:**
@forelse($tradeShowRequest->rollups as $rollup)
- **Type:** {{ $rollup['type']}}<br>
- **Quantity:** {{ $rollup['quantity'] }}<br>
@empty
- No Roll-Ups Needed
@endforelse
<br>

**Brochures:**
- **Brochures Needed:** {{ $tradeShowRequest->brochure_stand_needed ? 'Yes' : 'No' }}<br><br>
@forelse($tradeShowRequest->brochures as $brochure)
- **Type:** {{ $brochure['type']}}<br>
- **Quantity:** {{ $brochure['quantity'] }}<br>
@empty
- No Brochures Needed
@endforelse
<br>

**Flyers:**
@forelse($tradeShowRequest->flyers as $flyer)
- **Type:** {{ $flyer['type']}}<br>
- **Quantity:** {{ $flyer['quantity'] }}<br>
@empty
- No Flyers Needed
@endforelse
<br>

**Giveaways:**
@forelse($tradeShowRequest->giveaways as $giveaway)
- **Type:** {{ $giveaway['type']}}<br>
- **Quantity:** {{ $giveaway['quantity'] }}<br>
@empty
- No Giveaways Needed
@endforelse
<br>

**Documentation Stands:**
@forelse($tradeShowRequest->documentation_stands as $documentation_stand)
- **Type:** {{ $documentation_stand['type']}}<br>
- **Quantity:** {{ $documentation_stand['quantity'] }}<br>
@empty
- No Documentation Stands Needed
@endforelse
<br>

**Table Clothes Quantity:**
@if($tradeShowRequest->table_cloth_quantity > 0)
- **Table Clothes Needed:** {{ $tradeShowRequest->table_cloth_quantity  }}<br>
@else
- No Table Clothes Needed
@endif
<br>

**Additional Equipment:**
@if($tradeShowRequest->additional_equipment)
- {{ $tradeShowRequest->additional_equipment }}<br>
@else
- No Additional Equipment Needed
@endif
<br>

**Exhibitor Pass Names:**
@forelse($tradeShowRequest->exhibitor_pass_names as $exhibitor_pass_name)
- **Name:** {{ $exhibitor_pass_name }}<br>
@empty
- No Exhibitor Pass Names
@endforelse
<br>

**Parking Tickets:**
@if($tradeShowRequest->parking_tickets_quantity && $tradeShowRequest->parking_tickets_quantity > 0)
- **Parking Tickets Needed:** {{ $tradeShowRequest->parking_tickets_quantity }}<br>
@else
- No Parking Tickets Needed
@endif
<br>

<br><br>
Regards,<br>
{{ config('app.name') }}
</x-mail::message>
