<body style="margin: 0; padding: 0; background-color: #f4f4f5; font-family: Arial, Helvetica, sans-serif; color: #18181b;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 40px 15px;">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0"
                    style="max-width: 500px; background-color: #ffffff; border-radius: 10px; padding: 40px;">

                    <tr>
                        <td style="padding-bottom: 30px;">
                            <h1 style="margin: 0; font-size: 26px; font-weight: 700; color: #18181b;">
                                {{ config('app.name') }}
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h2 style="font-size: 21px; margin: 0 0 15px; color: #18181b;">
                                Alteração de email
                            </h2>

                            <p style="font-size: 15px; line-height: 1.7; color: #52525b; margin: 0 0 20px;">
                                Olá!
                            </p>

                            <p style="font-size: 15px; line-height: 1.7; color: #52525b; margin: 0 0 25px;">
                                Recebemos uma solicitação para redefinir o email da sua conta.
                                Clique no botão abaixo para confirmar e usar o email que o pedido foi enviado, como email da conta.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 10px 0 30px;">
                            <a href="{{ $url }}"
                                style="display: inline-block; background-color: #18181b; color: #ffffff; text-decoration: none; padding: 15px 35px; border-radius: 6px; font-size: 14px; font-weight: 600;">
                                Confirmar
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            {{-- <p style="font-size: 13px; line-height: 1.6; color: #71717a; margin: 0 0 15px;">
                                Este link é válido por tempo limitado. Caso não tenha solicitado a recuperação de senha, você pode ignorar este e-mail com segurança.
                            </p> --}}

                            <p style="font-size: 13px; line-height: 1.6; color: #71717a; margin: 0;">
                                Se o botão não funcionar, copie e cole o endereço abaixo no seu navegador:
                            </p>

                            <p style="font-size: 12px; word-break: break-all; color: #52525b; margin-top: 10px;">
                                {{ $url }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="border-top: 1px solid #e4e4e7; padding-top: 25px; margin-top: 25px;">
                            <p style="font-size: 12px; color: #a1a1aa; text-align: center; margin: 0;">
                                © {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>