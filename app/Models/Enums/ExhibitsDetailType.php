<?php

namespace App\Models\Enums;

enum ExhibitsDetailType: string
{
    case Booth = 'FD500/1-S Demoanlage (FD0500-A07SD2L-000-01, Abmessungen: 210cmx120cmx130cm, Gewicht: 450 kg)';
    case Table = 'FD500/1-S Schnittmodell (FD0500-A07SD1L-001-01, Abmessungen: 60cmx47cmx28cm, Gewicht: 17 kg)';
    case Other = 'FD1000/0,3-3(0,1-1)-F HLF/G6 "FZ1000" (FD1000-A68FD2L-000-00)';
    case Other2 = 'FD2000/3-S (FD2000-A09S1DL-007-01, Abmessungen: 112cmx74cmx120cm, Gewicht: 170 kg)';
}
