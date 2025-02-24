<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche de paie</title>
</head>

<body style="font-family: Arial, sans-serif; font-size: 12px;">

    <div style="width: 100%; padding-left: 15px; padding-right: 15px;">
        <div style="display: flex; flex-wrap: wrap; margin-right: -15px; margin-left: -15px;">

    <h2 style="text-align: center; margin-bottom: 20px;">BULLETIN DE SALAIRE</h2>
    
    <div class="row mb-3">
                    
        <div  style="flex: 0 0 50%; max-width: 50%; padding-right: 15px; padding-left: 15px;">

            <div class="table-responsive">
                <table style="width: 100%;border: 1px solid #000; border-collapse: collapse; margin-bottom: 20px;">
                    <tr>
                        <td style="border: 1px solid #000">Raison Sociale: {{$entreprise->Raison_Social}}</td>
                        <td style="border: 1px solid #000">N° CNSS:</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">Adresse: {{$entreprise->Siege}}</td>
                        <td style="border: 1px solid #000"></td>
                    </tr>
                </table>
            </div>
        </div>

        
        <div style="flex: 0 0 50%; max-width: 50%; padding-right: 15px; padding-left: 15px;">

            <div class="table-responsive">
                <table style="width: 100%;border: 1px solid #000; border-collapse: collapse; margin-bottom: 20px;">
                    <th style="border: 1px solid #000" >Période</th>
                    <th style="border: 1px solid #000">Édité le :</th>
                    <tr>
                        <td style="border: 1px solid #000">{{ now()->format('F Y') }}</td>
                        <td style="border: 1px solid #000">{{ now()->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        
        <div style="flex: 0 0 50%; max-width: 50%; padding-right: 15px; padding-left: 15px;">

            <div class="table-responsive">
                <table style="width: 100%;border: 1px solid #000; border-collapse: collapse; margin-bottom: 20px;">
                        <td style="border: 1px solid #000">Nom:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->name }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">Prénom:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->Prenom }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">Matricule:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->id }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">Emploi:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->position }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">Service:</td>
                        <td style="border: 1px solid #000">{{ $service->name }}</td>
                    </tr>
                </table>
            </div>
        </div>

        
        <div style="flex: 0 0 50%; max-width: 50%; padding-right: 15px; padding-left: 15px;">

            <div class="table-responsive">
                <table style="width: 100%;border: 1px solid #000; border-collapse: collapse; margin-bottom: 20px;">
                    <tr>
                        <td style="border: 1px solid #000">Date Embauche:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->Date_embauche }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">Date Ancienneté:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->Date_embauche }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">Date de Naissance:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->Date_naissance }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">N° CIN:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->CIN }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #000">N° CNSS:</td>
                        <td style="border: 1px solid #000">{{ Auth::guard('employees')->user()->cnss_number ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="flex: 0 0 50%; max-width: 50%; padding-right: 15px; padding-left: 15px;">

            <div class="table-responsive">
                <table style="width: 100%;border: 1px solid #000; border-collapse: collapse; margin-bottom: 20px;">
                    <tr>
                       <td style="border: 1px solid #000">Mode de paiement : </td>
                       <td style="border: 1px solid #000">{{$entreprise->mode_paiement}}</td>
                    </tr>
               </table>
            </div>
        </div>


        <div class="table-responsive">
            <table style="width: 100%;border: 1px solid #000; border-collapse: collapse;">
                <tr>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center;">LIBELLE</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center;">NBRE/BASE</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center;">TAUX</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center;">GAIN</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center;">RETENUE</th>
                </tr>
            
                <tr>
                    <td style="border: 1px solid #000">Sal. Base Horaire</td>
                    <td style="text-align: right;border: 1px solid #000">{{ (float)$nbr_heure->sum_heure }}</td>
                    <td style="text-align: right;border: 1px solid #000" >{{(float)Auth::guard('employees')->user()->sal_base_horaire }}</td>
                    <td style="text-align: right;border: 1px solid #000">{{$sal_base}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000">Prime d'Ancienneté</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">{{$taux_anciente->taux}}</td>
                    <td style="text-align: right;border: 1px solid #000">{{ $prime_ancienete }}</td>
                    <td style="border: 1px solid #000"></td>
                </tr>
                        
                    @foreach ($primes as $prime)
                    <tr>
                        
                        <td style="border: 1px solid #000">Prime {{$prime->type_primes}}</td>
                        <td style="border: 1px solid #000"></td>
                        <td style="border: 1px solid #000"></td>
                        <td style="text-align: right;border: 1px solid #000"> {{(float)$prime->montant }}</td>
                        <td style="border: 1px solid #000"></td>
                    </tr>
                       
                    @endforeach
                
                   
                <tr>
                    <td style="border: 1px solid #000">Brut Réel</td>
                    <td style="text-align: right;border: 1px solid #000">{{$brut_reel}}</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000">Brut Imposable</td>
                    <td style="text-align: right;border: 1px solid #000">{{$brut_reel}}</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000">Cotisation CNSS</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;">4.48</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">{{$cot_cnss}}</td>
                </tr>

                <tr>
                    <td style="border: 1px solid #000">Cotisation AMO</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">2.26</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">{{ $cot_amo}}</td>
                </tr>

                <tr>
                    <td style="border: 1px solid #000">Cotisation CIMR</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">6</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">{{$cot_cimr}}</td>
                </tr>

                <tr>
                    <td style="border: 1px solid #000">Frais Professionnels</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">20</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">{{ $frais_pro}}</td>
                </tr>

                <tr>
                    <td style="border: 1px solid #000">Net Imposable</td>
                    <td style="text-align: right;border: 1px solid #000">{{$net_imposable}}</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000">IR</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">{{$IR}}</td>
                </tr>

                <tr>
                    <td style="border: 1px solid #000">Charge Familial</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                    <td style="text-align: right;border: 1px solid #000">{{$charge_familial}}</td>
                    <td style="border: 1px solid #000"></td>
                </tr>

                <tr>
                    <td style="border: 1px solid #000">Gain Net</td>
                    <td style="text-align: right;">{{$sal_net}}</td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                    <td style="border: 1px solid #000"></td>
                </tr>
                
            </table>
           
        </div>

</div>
</div>
</body>
</html>
