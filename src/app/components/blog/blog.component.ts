import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-blog',
  imports: [CommonModule],
  templateUrl: './blog.component.html',
  styleUrl: './blog.component.css'
})
export class BlogComponent {
  posts = [
    {
      icon: '🤖',
      tag: 'IA Générative', tagColor: 'text-amber-700 bg-amber-50',
      title: 'ChatGPT et l\'éducation au Maroc : opportunités et défis',
      desc: 'Comment les outils d\'IA générative peuvent transformer l\'enseignement dans les régions rurales du Maroc.',
      author: 'Said Tantan', date: '10 Juin 2025', readTime: '5 min',
    },
    {
      icon: '🐍',
      tag: 'Python', tagColor: 'text-amber-700 bg-amber-50',
      title: 'Débuter avec Python pour l\'IA : guide complet en français',
      desc: 'Un tutoriel pas-à-pas pour installer Python, NumPy, Pandas et créer votre premier modèle ML.',
      author: 'Khadija Ait', date: '5 Juin 2025', readTime: '8 min',
    },
    {
      icon: '☁️',
      tag: 'Azure AI', tagColor: 'text-amber-700 bg-amber-50',
      title: 'Azure Cognitive Services : déployer de l\'IA dans le cloud',
      desc: 'Guide pratique pour utiliser les services d\'IA Microsoft Azure dans vos projets Angular.',
      author: 'Mohammed Souss', date: '1 Juin 2025', readTime: '6 min',
    },
    {
      icon: '🌍',
      tag: 'IA au Maroc', tagColor: 'text-amber-700 bg-amber-50',
      title: 'L\'écosystème IA au Maroc en 2025 : état des lieux',
      desc: 'Panorama des startups, universités et initiatives gouvernementales autour de l\'IA au Maroc.',
      author: 'Fatima Sahara', date: '28 Mai 2025', readTime: '10 min',
    },
    {
      icon: '🎯',
      tag: 'Prompt Engineering', tagColor: 'text-amber-700 bg-amber-50',
      title: '10 techniques avancées de Prompt Engineering pour 2025',
      desc: 'Maîtrisez l\'art du prompting pour obtenir des résultats professionnels avec les LLMs.',
      author: 'Said Tantan', date: '20 Mai 2025', readTime: '7 min',
    },
    {
      icon: '🚀',
      tag: 'Opportunités', tagColor: 'text-amber-700 bg-amber-50',
      title: 'Stages et emplois IA pour les jeunes marocains en 2025',
      desc: 'Les meilleures opportunités dans les entreprises tech, startups et ONG qui recrutent en IA.',
      author: 'Khadija Ait', date: '15 Mai 2025', readTime: '4 min',
    },
  ];
}
