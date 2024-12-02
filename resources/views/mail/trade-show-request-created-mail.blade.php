<x-mail::message>

# Hi Marketing Team,
A new trade show request has been created. <br>Here are the details:<br>
<br>

## Contact Information
---
**First Name:** {{ $data->firstName }}<br>
**Last Name:** {{ $data->lastName }}<br>
**Email:** {{ $data->email }}<br><br>



## Trade Show Information
---
**Trade Show Name:** <br>{{ $data->tradeShowName }}<br><br>
**Trade Show Start Date:**<br> {{ $data->startsAt->format('Y-m-d') }}<br><br>
**Trade Show End Date:**<br> {{ $data->endsAt->format('Y-m-d') }}<br><br>
**Trade Show Location:**<br> {{ $data->location }}<br><br>
**Present Exhibits:**
@foreach ($data->exhibits as $item)
- {{ $item->name }} <small>({{ $item->material_number }})</small><br>
@endforeach
<br><br>
**Tools Needed:**
@forelse($data->tools as $tool)
- {{ $tool }}<br>
@empty
- No Tools Needed
@endforelse
<br>
**Shipping Method:**<br> {{ $data->shippingMethod->value }}<br><br>

## Marketing Materials
---
**Banners:**
@forelse($data->banners as $banner)
- **Type:** {{ $banner->name }}<br>
- **Material Number:** {{ $banner->material_number }}<br>
- **Quantity:** {{ $banner->quantity }}<br><br>
@empty
- No Banners Needed
@endforelse
<br>

**Roll-Ups:**
@forelse($data->rollups as $rollup)
- **Type:** {{ $rollup->name }}<br>
- **Material Number:** {{ $rollup->material_number }}<br>
- **Quantity:** {{ $rollup->quantity }}<br><br>
@empty
- No Roll-Ups Needed
@endforelse
<br>

**Brochures:**
- **Brochure Stand Needed:** {{ $data->brochureStandNeeded ? 'Yes' : 'No' }}<br><br>
@forelse($data->brochures as $brochure)
- **Type:** {{ $brochure->name }}<br>
- **Material Number:** {{ $brochure->material_number }}<br>
- **Quantity:** {{ $brochure->quantity }}<br><br>
@empty
- No Brochures Needed
@endforelse
<br>

**Flyers:**
@forelse($data->flyers as $flyer)
- **Type:** {{ $flyer->name }}<br>
- **Material Number:** {{ $flyer->material_number }}<br>
- **Quantity:** {{ $flyer->quantity }}<br><br>
@empty
- No Flyers Needed
@endforelse
<br>

**Giveaways:**
@forelse($data->giveaways as $giveaway)
- **Type:** {{ $giveaway->name }}<br>
- **Material Number:** {{ $giveaway->material_number }}<br>
- **Quantity:** {{ $giveaway->quantity }}<br><br>
@empty
- No Giveaways Needed
@endforelse
<br>

**Data Sheet Stands:**
@if($data->dataSheetStandsQuantity && $data->dataSheetStandsQuantity > 0)
- **Quantity:** {{ $data->dataSheetStandsQuantity }}<br>
@else
- No Data Sheet Stands Needed
@endif
<br>

**Additional Equipment:**
@if($data->additionalEquipment)
- {{ $data->additionalEquipment }}<br>
@else
- No Additional Equipment Needed
@endif
<br>

**Exhibitor Pass Names:**
@forelse($data->exhibitorPassNames as $exhibitorPassName)
- **Name:** {{ $exhibitorPassName['name'] }}<br>
@isset($exhibitorPassName['email'])
- **Email:** {{ $exhibitorPassName['email'] }}<br><br>
@endisset
@empty
- No Exhibitor Pass Names
@endforelse
<br>

**Parking Tickets:**
@if($data->parkingTicketsQuantity && $data->parkingTicketsQuantity > 0)
- **Parking Tickets Needed:** {{ $data->parkingTicketsQuantity }}<br>
@else
- No Parking Tickets Needed
@endif
<br>

<br><br>
Regards,<br>
{{ config('app.name') }}
</x-mail::message>
