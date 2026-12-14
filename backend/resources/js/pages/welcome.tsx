import { Head, Link, usePage } from '@inertiajs/react';
import { dashboard, login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Início" />
            <div className="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
                <header className="mb-6 w-full max-w-[335px] text-sm not-has-[nav]:hidden lg:max-w-4xl">
                    <nav className="flex items-center justify-end gap-4">
                        {auth.user ? (
                            <Link
                                href={dashboard()}
                                className="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                            >
                                Painel
                            </Link>
                        ) : (
                            <>
                                <Link
                                    href={login()}
                                    className="inline-block rounded-sm border border-transparent px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#19140035] dark:text-[#EDEDEC] dark:hover:border-[#3E3E3A]"
                                >
                                    Entrar
                                </Link>
                                {/* @chisel-registration */}
                                <Link
                                    href={register()}
                                    className="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                                >
                                    Cadastrar
                                </Link>
                                {/* @end-chisel-registration */}
                            </>
                        )}
                    </nav>
                </header>
                <main className="w-full max-w-4xl rounded-xl border border-current/10 p-8 lg:p-14">
                    <img src="/favicon.svg" alt="" width="64" height="64" />
                    <h1 className="mt-6 text-4xl font-semibold">Vértice</h1>
                    <p className="mt-3 text-lg">Gestão de vendas e atendimento para restaurantes</p>
                    <p className="mt-6 max-w-xl text-sm">
                        Esta é a interface auxiliar do servidor. Para acessar conversas,
                        pedidos e caixa na demonstração local, abra o painel operacional.
                    </p>
                    <a className="mt-6 inline-block font-medium underline underline-offset-4" href="http://127.0.0.1:5173">
                        Abrir painel operacional local
                    </a>
                </main>
            </div>
        </>
    );
}
