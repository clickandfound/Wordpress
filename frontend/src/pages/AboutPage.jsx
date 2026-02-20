import React from 'react';
import { Link } from 'react-router-dom';
import { CheckCircle2, ArrowRight } from 'lucide-react';
import { Card, CardContent } from '../components/ui/card';
import Header from '../components/Header';
import Footer from '../components/Footer';
import { aboutData, statsData } from '../mockData';

const AboutPage = () => {
  return (
    <div className="min-h-screen bg-gray-900">
      <Header />

      {/* Hero Section */}
      <section className="relative h-96 mt-20">
        <div className="absolute inset-0">
          <img
            src={aboutData.hero.image}
            alt="About Us"
            className="w-full h-full object-cover"
          />
          <div className="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/90 to-gray-900/60"></div>
        </div>
        
        <div className="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
          <div className="max-w-3xl">
            <h1 className="text-5xl md:text-7xl font-bold text-white mb-4">
              {aboutData.hero.title}
            </h1>
            <p className="text-2xl text-emerald-400 font-semibold mb-4">
              {aboutData.hero.subtitle}
            </p>
            <p className="text-xl text-gray-300">
              {aboutData.hero.description}
            </p>
          </div>
        </div>
      </section>

      {/* Stats */}
      <section className="py-16 bg-gray-800">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            {statsData.map((stat) => (
              <div key={stat.id} className="text-center">
                <div className="text-5xl font-bold text-emerald-400 mb-2">
                  {stat.value}{stat.suffix}
                </div>
                <div className="text-lg font-semibold text-white tracking-wider">
                  {stat.label}
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Who We Are */}
      <section className="py-20 bg-gray-900">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h2 className="text-4xl font-bold text-white mb-8">{aboutData.whoWeAre.title}</h2>
            <p className="text-xl text-gray-300 leading-relaxed">
              {aboutData.whoWeAre.content}
            </p>
          </div>
        </div>
      </section>

      {/* Our Journey */}
      <section className="py-20 bg-gray-800">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h2 className="text-4xl font-bold text-white mb-8">{aboutData.ourJourney.title}</h2>
            <p className="text-xl text-gray-300 leading-relaxed">
              {aboutData.ourJourney.content}
            </p>
          </div>
        </div>
      </section>

      {/* Leadership */}
      <section className="py-20 bg-gray-900">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h2 className="text-4xl font-bold text-white mb-8">{aboutData.leadership.title}</h2>
            <p className="text-xl text-gray-300 leading-relaxed">
              {aboutData.leadership.content}
            </p>
          </div>
        </div>
      </section>

      {/* Vision & Mission */}
      <section className="py-20 bg-gray-800">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid md:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <Card className="bg-gradient-to-br from-emerald-900 to-emerald-800 border-emerald-700">
              <CardContent className="p-8">
                <h3 className="text-3xl font-bold text-white mb-6">{aboutData.vision.title}</h3>
                <p className="text-emerald-50 text-lg leading-relaxed">
                  {aboutData.vision.content}
                </p>
              </CardContent>
            </Card>
            
            <Card className="bg-gradient-to-br from-gray-800 to-gray-700 border-gray-600">
              <CardContent className="p-8">
                <h3 className="text-3xl font-bold text-white mb-6">{aboutData.mission.title}</h3>
                <p className="text-gray-200 text-lg leading-relaxed">
                  {aboutData.mission.content}
                </p>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      {/* Core Values */}
      <section className="py-20 bg-gray-900">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-6xl mx-auto">
            <h2 className="text-4xl font-bold text-white mb-12 text-center">
              {aboutData.values.title}
            </h2>
            <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
              {aboutData.values.items.map((value) => (
                <div
                  key={value.id}
                  className="bg-gray-800 p-8 rounded-lg border border-gray-700 hover:border-emerald-600 transition-all"
                >
                  <div className="w-12 h-12 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                    <CheckCircle2 className="h-6 w-6 text-emerald-400" />
                  </div>
                  <h3 className="text-2xl font-bold text-white mb-3">{value.title}</h3>
                  <p className="text-gray-400 leading-relaxed">{value.description}</p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="py-20 bg-gradient-to-r from-emerald-900 to-emerald-700">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-4xl font-bold text-white mb-6">
            Want to Learn More?
          </h2>
          <p className="text-xl text-emerald-100 mb-8 max-w-2xl mx-auto">
            Discover our services and how we can partner with your business
          </p>
          <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
            <Link to="/">
              <button className="bg-white hover:bg-gray-100 text-emerald-900 px-8 py-4 text-lg font-semibold rounded-lg inline-flex items-center group transition-all">
                View Services
                <ArrowRight className="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" />
              </button>
            </Link>
            <Link to="/contact">
              <button className="bg-transparent hover:bg-white/10 text-white border-2 border-white px-8 py-4 text-lg font-semibold rounded-lg transition-all">
                Contact Us
              </button>
            </Link>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default AboutPage;
