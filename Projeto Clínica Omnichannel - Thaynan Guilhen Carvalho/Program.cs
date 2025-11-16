using System;
using ClinicaOmnichannel.Models;
using Microsoft.EntityFrameworkCore;
using Pomelo.EntityFrameworkCore.MySql;  // Adicionar esta linha

var builder = WebApplication.CreateBuilder(args);

// Adicionar DbContext com MySQL
builder.Services.AddDbContext<AppDbContext>(options =>
    options.UseMySql(builder.Configuration.GetConnectionString("DefaultConnection"),
    new MySqlServerVersion(new Version(8, 0, 21))));  // Ajuste a versão do MySQL se necessário

// Adicionar controladores e CORS
builder.Services.AddControllers();
builder.Services.AddCors(options => {
    options.AddPolicy("AllowAll", policy => policy.AllowAnyOrigin().AllowAnyMethod().AllowAnyHeader());
});

var app = builder.Build();

// Usar CORS
app.UseCors("AllowAll");

// Mapear controladores
app.MapControllers();

// Servir arquivos estáticos (HTML/JS/CSS)
app.UseStaticFiles();

// Rota padrão para index.html
app.MapFallbackToFile("index.html");

app.Run();